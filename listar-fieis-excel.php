<?php
use Mmc\Igreja\Domain\Model\Fiel;
use Mmc\Igreja\Infrastructure\Persistence\ConnectionCreator;

// Adiciona as classes do PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

require_once 'vendor/autoload.php';

// --- SEÇÃO DE CARREGAMENTO DE DADOS ---

$pdo = ConnectionCreator::createConnection();

$statement = $pdo->query('SELECT * FROM fieis;');

$fieisDataList = $statement->fetchAll(PDO::FETCH_ASSOC);
$fieisList = [];

foreach ($fieisDataList as $fielNewData) {
// Assumindo que a classe Fiel tem getters ou propriedades públicas para os dados
        $fieisList[] = new Fiel(
        $fielNewData['id'],
        $fielNewData['nome'],
        $fielNewData['telefone'],
        $fielNewData['endereco'],
        $fielNewData['atendimento']
    );
}

// --- SEÇÃO DE GERAÇÃO DO EXCEL ---

// 1. Cria um novo objeto Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Lista de Fiéis');

// 2. Define o cabeçalho
$cabecalho = [
    'ID', 
    'Nome', 
    'Telefone', 
    'Endereço', 
    'Atendimento'
];

$coluna = 'A';
foreach ($cabecalho as $titulo) {
    $sheet->setCellValue($coluna . '1', $titulo);
    $coluna++;
}

// 3. Formata o cabeçalho (opcional)
$headerStyle = [
    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FF4CAF50'], // Verde
    ],
    'borders' => [
            'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];

// CORREÇÃO: Pega o nome da última coluna preenchida ('E')
$ultimaColuna = $sheet->getHighestColumn(); 

// Aplica o estilo do cabeçalho de A1 até a última coluna preenchida
$sheet->getStyle('A1:' . $ultimaColuna . '1')->applyFromArray($headerStyle); 

// 4. Preenche os dados dos fiéis
$linha = 2;
foreach ($fieisList as $fiel) {
    // É necessário que a classe Fiel tenha métodos públicos (getters) 
    // ou propriedades públicas para acessar os dados.
    // Estou assumindo métodos como getId(), getNome(), etc.
    $sheet->setCellValue('A' . $linha, $fiel->id());
    $sheet->setCellValue('B' . $linha, $fiel->nome());
    $sheet->setCellValue('C' . $linha, $fiel->telefone());
    $sheet->setCellValue('D' . $linha, $fiel->endereco());
    $sheet->setCellValue('E' . $linha, $fiel->atendimento());

    $linha++;
}

// 5. Ajusta a largura das colunas automaticamente
foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// 6. Salva o arquivo Excel (Formato .xlsx)
$nomeArquivo = 'lista_de_fieis_' . date('Ymd_His') . '.xlsx';

// Configura o cabeçalho HTTP para download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $nomeArquivo . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
// Salva o arquivo diretamente para a saída (download)
$writer->save('php://output');

exit;
?>