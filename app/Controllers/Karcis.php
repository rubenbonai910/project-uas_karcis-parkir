<?php

namespace App\Controllers;

use App\Models\KarcisModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;
use DateTimeImmutable;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;

class Karcis extends BaseController
{
    private const FOTO_DIRECTORY = ROOTPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . 'karcis';

    private KarcisModel $karcisModel;

    public function __construct()
    {
        $this->karcisModel = new KarcisModel();
    }

    public function index(): string
    {
        $keyword = trim((string) $this->request->getGet('keyword'));
        $status = (string) $this->request->getGet('status');
        $query = $this->joinedTickets();

        if ($keyword !== '') {
            $query->groupStart()
                ->like('karcis.kode_karcis', $keyword)
                ->orLike('karcis.plat_nomor', $keyword)
                ->groupEnd();
        }

        if (in_array($status, ['masuk', 'keluar'], true)) {
            $query->where('karcis.status', $status);
        } else {
            $status = '';
        }

        return view('karcis/index', [
            'title' => 'Daftar karcis',
            'karcis' => $query->orderBy('karcis.waktu_masuk', 'DESC')->paginate(5, 'karcis'),
            'pager' => $this->karcisModel->pager,
            'keyword' => $keyword,
            'status' => $status,
        ]);
    }

    public function exportReport()
    {
        $period = (string) $this->request->getGet('periode');
        if (! in_array($period, ['harian', 'bulanan', 'tahunan'], true)) {
            $period = 'harian';
        }

        $periodValue = (string) $this->request->getGet('nilai');
        [$start, $end, $label, $periodValue] = $this->reportRange($period, $periodValue);
        $tickets = $this->reportTickets($start, $end)->orderBy('karcis.waktu_masuk', 'DESC')->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Parkir');
        $sheet->setCellValue('A1', 'LAPORAN PARKIR');
        $sheet->setCellValue('A2', 'Periode');
        $sheet->setCellValue('B2', $label);
        $sheet->setCellValue('A3', 'Jumlah masuk');
        $sheet->setCellValue('B3', $this->karcisModel
            ->where('waktu_masuk >=', $start)
            ->where('waktu_masuk <', $end)
            ->countAllResults());
        $sheet->setCellValue('A4', 'Jumlah keluar');
        $sheet->setCellValue('B4', $this->karcisModel
            ->where('waktu_keluar >=', $start)
            ->where('waktu_keluar <', $end)
            ->countAllResults());
        $sheet->setCellValue('A5', 'Pendapatan');
        $sheet->setCellValue('B5', (float) ($this->karcisModel
            ->selectSum('biaya')
            ->where('waktu_keluar >=', $start)
            ->where('waktu_keluar <', $end)
            ->first()['biaya'] ?? 0));

        $headers = ['Kode Karcis', 'Plat Nomor', 'Jenis Kendaraan', 'Waktu Masuk', 'Waktu Keluar', 'Petugas', 'Status', 'Biaya'];
        $sheet->fromArray($headers, null, 'A7');

        $row = 8;
        foreach ($tickets as $ticket) {
            $sheet->fromArray([
                $ticket['kode_karcis'],
                $ticket['plat_nomor'],
                ucfirst($ticket['jenis_kendaraan']),
                date('d/m/Y H:i', strtotime($ticket['waktu_masuk'])),
                $ticket['waktu_keluar'] ? date('d/m/Y H:i', strtotime($ticket['waktu_keluar'])) : 'Belum keluar',
                $ticket['nama_petugas'] ?? '-',
                $ticket['status'] === 'masuk' ? 'Sedang parkir' : 'Sudah keluar',
                $ticket['status'] === 'keluar' ? (float) $ticket['biaya'] : 0,
            ], null, 'A' . $row);
            $row++;
        }

        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A7:H7')->getFont()->setBold(true);
        $sheet->getStyle('A7:H7')->getFill()->setFillType('solid')->getStartColor()->setRGB('15775A');
        $sheet->getStyle('A7:H7')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('B5')->getNumberFormat()->setFormatCode('"Rp" #,##0');
        $sheet->getStyle('H8:H' . max(8, $row - 1))->getNumberFormat()->setFormatCode('"Rp" #,##0');
        $sheet->freezePane('A8');
        $sheet->setAutoFilter('A7:H' . max(7, $row - 1));

        foreach (['A' => 22, 'B' => 18, 'C' => 18, 'D' => 20, 'E' => 20, 'F' => 22, 'G' => 18, 'H' => 16] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'laporan-');
        if ($tempFile === false) {
            throw new RuntimeException('File sementara laporan Excel tidak dapat dibuat.');
        }

        try {
            (new Xlsx($spreadsheet))->save($tempFile);
            $content = file_get_contents($tempFile);
            if ($content === false) {
                throw new RuntimeException('File laporan Excel tidak dapat dibaca.');
            }
        } finally {
            if (is_file($tempFile) && ! unlink($tempFile)) {
                log_message('error', 'File sementara laporan Excel tidak dapat dihapus: ' . $tempFile);
            }
        }

        $filename = 'laporan-parkir-' . $period . '-' . preg_replace('/[^A-Za-z0-9-]/', '-', $periodValue) . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($content);
    }

    public function report(): string
    {
        $period = (string) $this->request->getGet('periode');
        if (! in_array($period, ['harian', 'bulanan', 'tahunan'], true)) {
            $period = 'harian';
        }

        $periodValue = (string) $this->request->getGet('nilai');
        [$start, $end, $label, $periodValue, $filterError] = $this->reportRange($period, $periodValue);

        $entryCount = $this->karcisModel
            ->where('waktu_masuk >=', $start)
            ->where('waktu_masuk <', $end)
            ->countAllResults();

        $exitCount = $this->karcisModel
            ->where('waktu_keluar >=', $start)
            ->where('waktu_keluar <', $end)
            ->countAllResults();

        $revenue = $this->karcisModel
            ->selectSum('biaya')
            ->where('waktu_keluar >=', $start)
            ->where('waktu_keluar <', $end)
            ->first()['biaya'] ?? 0;

        $query = $this->reportTickets($start, $end);

        return view('karcis/report', [
            'title' => 'Laporan parkir',
            'period' => $period,
            'periodValue' => $periodValue,
            'periodLabel' => $label,
            'filterError' => $filterError,
            'entryCount' => $entryCount,
            'exitCount' => $exitCount,
            'revenue' => (float) $revenue,
            'karcis' => $query->orderBy('karcis.waktu_masuk', 'DESC')->paginate(10, 'laporan'),
            'pager' => $this->karcisModel->pager,
        ]);
    }

    private function reportTickets(string $start, string $end)
    {
        return $this->joinedTickets()
            ->groupStart()
            ->where('karcis.waktu_masuk >=', $start)
            ->where('karcis.waktu_masuk <', $end)
            ->orGroupStart()
            ->where('karcis.waktu_keluar >=', $start)
            ->where('karcis.waktu_keluar <', $end)
            ->groupEnd()
            ->groupEnd();
    }

    public function new(): string
    {
        return view('karcis/form', [
            'title' => 'Catat kendaraan masuk',
            'heading' => 'Catat kendaraan masuk',
            'karcis' => null,
            'submitUrl' => site_url('karcis'),
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->ticketRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photo = $this->savePhoto();
        $code = $this->newTicketCode();
        $inserted = $this->karcisModel->insert([
            'kode_karcis' => $code,
            'plat_nomor' => strtoupper(trim((string) $this->request->getPost('plat_nomor'))),
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'waktu_masuk' => date('Y-m-d H:i:s'),
            'waktu_keluar' => null,
            'biaya' => 0,
            'status' => 'masuk',
            'petugas_id' => session('user_id'),
            'foto' => $photo,
        ]);

        if ($inserted === false) {
            $this->removePhoto($photo);
            log_message('error', 'Gagal menyimpan karcis parkir untuk plat ' . $this->request->getPost('plat_nomor'));

            return redirect()->back()->withInput()->with('error', 'Karcis gagal disimpan. Periksa log aplikasi.');
        }

        return redirect()->to('/karcis/' . $inserted)->with('success', 'Kendaraan masuk berhasil dicatat.');
    }

    public function show(int $id): string
    {
        $ticket = $this->joinedTickets()->where('karcis.id', $id)->first();

        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('Karcis tidak ditemukan.');
        }

        return view('karcis/show', ['title' => 'Detail karcis', 'karcis' => $ticket]);
    }

    public function receipt(int $id): string
    {
        $ticket = $this->joinedTickets()->where('karcis.id', $id)->first();

        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('Karcis tidak ditemukan.');
        }

        return view('karcis/receipt', [
            'title' => 'Struk karcis',
            'karcis' => $ticket,
        ]);
    }

    public function edit(int $id): string
    {
        $ticket = $this->karcisModel->find($id);

        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('Karcis tidak ditemukan.');
        }

        return view('karcis/form', [
            'title' => 'Ubah data kendaraan',
            'heading' => 'Ubah data kendaraan',
            'karcis' => $ticket,
            'submitUrl' => site_url('karcis/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $ticket = $this->karcisModel->find($id);

        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('Karcis tidak ditemukan.');
        }

        if (! $this->validate($this->ticketRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photo = $this->savePhoto($ticket['foto']);
        $updated = $this->karcisModel->update($id, [
            'plat_nomor' => strtoupper(trim((string) $this->request->getPost('plat_nomor'))),
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'foto' => $photo,
        ]);

        if (! $updated) {
            if ($photo !== $ticket['foto']) {
                $this->removePhoto($photo);
            }
            log_message('error', 'Gagal memperbarui karcis parkir ID: ' . $id);

            return redirect()->back()->withInput()->with('error', 'Data karcis gagal diperbarui.');
        }

        if ($ticket['foto'] && $photo !== $ticket['foto']) {
            $this->removePhoto($ticket['foto']);
        }

        return redirect()->to('/karcis/' . $id)->with('success', 'Data karcis berhasil diperbarui.');
    }

    public function checkout(int $id)
    {
        $ticket = $this->karcisModel->find($id);

        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('Karcis tidak ditemukan.');
        }

        if ($ticket['status'] !== 'masuk') {
            return redirect()->to('/karcis/' . $id)->with('error', 'Kendaraan ini sudah tercatat keluar.');
        }

        $exitTime = new DateTimeImmutable();
        $entryTime = new DateTimeImmutable($ticket['waktu_masuk']);
        $hours = max(1, (int) ceil(($exitTime->getTimestamp() - $entryTime->getTimestamp()) / 3600));
        $hourlyRate = $ticket['jenis_kendaraan'] === 'motor' ? 2000 : 5000;
        $fee = $hours * $hourlyRate;

        if (! $this->karcisModel->update($id, [
            'waktu_keluar' => $exitTime->format('Y-m-d H:i:s'),
            'biaya' => $fee,
            'status' => 'keluar',
        ])) {
            log_message('error', 'Gagal mencatat kendaraan keluar untuk karcis ID: ' . $id);

            return redirect()->to('/karcis/' . $id)->with('error', 'Kendaraan gagal dicatat keluar. Silakan coba kembali.');
        }

        return redirect()->to('/karcis/' . $id)->with('success', 'Kendaraan keluar dicatat. Total biaya: Rp ' . number_format($fee, 0, ',', '.') . '.');
    }

    public function delete(int $id)
    {
        $ticket = $this->karcisModel->find($id);

        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound('Karcis tidak ditemukan.');
        }

        if (! $this->karcisModel->delete($id)) {
            log_message('error', 'Gagal menghapus karcis parkir ID: ' . $id);

            return redirect()->to('/karcis')->with('error', 'Karcis gagal dihapus.');
        }

        $this->removePhoto($ticket['foto']);

        return redirect()->to('/karcis')->with('success', 'Karcis berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function ticketRules(): array
    {
        return [
            'plat_nomor' => 'required|min_length[3]|max_length[15]|regex_match[/^[A-Za-z0-9 -]+$/]',
            'jenis_kendaraan' => 'required|in_list[motor,mobil]',
            'foto' => 'permit_empty|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
        ];
    }

    private function newTicketCode(): string
    {
        do {
            $code = 'PK-' . date('ymdHis') . '-' . random_int(100, 999);
        } while ($this->karcisModel->where('kode_karcis', $code)->first());

        return $code;
    }

    private function savePhoto(?string $oldPhoto = null): ?string
    {
        $file = $this->request->getFile('foto');

        if (! $file instanceof UploadedFile || ! $file->isValid() || $file->hasMoved()) {
            return $oldPhoto;
        }

        if (! is_dir(self::FOTO_DIRECTORY) && ! mkdir(self::FOTO_DIRECTORY, 0755, true) && ! is_dir(self::FOTO_DIRECTORY)) {
            throw new RuntimeException('Folder upload karcis tidak dapat dibuat.');
        }

        $name = $file->getRandomName();
        $file->move(self::FOTO_DIRECTORY, $name);

        return $name;
    }

    private function removePhoto(?string $name): void
    {
        if ($name === null || $name === '') {
            return;
        }

        $path = self::FOTO_DIRECTORY . DIRECTORY_SEPARATOR . basename($name);

        if (is_file($path) && ! unlink($path)) {
            log_message('error', 'Tidak dapat menghapus file foto karcis: ' . $name);
        }
    }

    private function joinedTickets()
    {
        return $this->karcisModel
            ->select('karcis.*, users.nama AS nama_petugas')
            ->join('users', 'users.id = karcis.petugas_id', 'left');
    }

    /**
     * @return array{0: string, 1: string, 2: string, 3: string, 4: ?string}
     */
    private function reportRange(string $period, string $value): array
    {
        $today = new DateTimeImmutable();
        $format = $period === 'harian' ? 'Y-m-d' : ($period === 'bulanan' ? 'Y-m' : 'Y');
        $defaultValue = $today->format($format);
        $input = $value !== '' ? $value : $defaultValue;
        $dateValue = $period === 'harian' ? $input : ($period === 'bulanan' ? $input . '-01' : $input . '-01-01');
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateValue);
        $valid = $date !== false && $date->format($format) === $input;

        if (! $valid) {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $period === 'harian'
                ? $defaultValue
                : ($period === 'bulanan' ? $defaultValue . '-01' : $defaultValue . '-01-01'));
            $input = $defaultValue;
            $error = 'Nilai periode tidak valid. Menampilkan periode default.';
        } else {
            $error = null;
        }

        $start = $date->setTime(0, 0);
        $end = match ($period) {
            'harian' => $start->modify('+1 day'),
            'bulanan' => $start->modify('+1 month'),
            'tahunan' => $start->modify('+1 year'),
        };

        $label = match ($period) {
            'harian' => $start->format('d/m/Y'),
            'bulanan' => $this->indonesianMonth($start->format('n')) . ' ' . $start->format('Y'),
            'tahunan' => $start->format('Y'),
        };

        return [$start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s'), $label, $input, $error];
    }

    private function indonesianMonth(string $month): string
    {
        $months = [
            '1' => 'Januari',
            '2' => 'Februari',
            '3' => 'Maret',
            '4' => 'April',
            '5' => 'Mei',
            '6' => 'Juni',
            '7' => 'Juli',
            '8' => 'Agustus',
            '9' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        return $months[$month];
    }
}
