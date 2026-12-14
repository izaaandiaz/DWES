<?php
// Página generada desde el servidor con la información sobre Ada Lovelace
$titulo = "Ada Lovelace";
$subtitulo = "Semana de la Programación y Día de Ada Lovelace";

$secciones = [
    [
        "titulo" => "1. ¿Quién era?",
        "imagen" => "img/ada-lovelace.svg",
        "alt" => "Retrato ilustrado de Ada Lovelace",
        "texto" => [
            "Augusta Ada King, condesa de Lovelace (Londres, 10 de diciembre de 1815 – 27 de noviembre de 1852), más conocida como Ada Lovelace, fue una matemática y escritora británica.",
            "Era hija del poeta Lord Byron y de Anne Isabella Milbanke. Su madre, apasionada de las matemáticas, hizo que recibiera una formación científica muy poco habitual para una mujer de su época.",
            "Está considerada la primera persona programadora de la historia.",
        ],
    ],
    [
        "titulo" => "2. ¿Con quién trabajaba?",
        "imagen" => "img/charles-babbage.svg",
        "alt" => "Retrato ilustrado de Charles Babbage",
        "texto" => [
            "Trabajó con Charles Babbage (1791-1871), matemático e inventor británico, profesor en la Universidad de Cambridge, al que conoció en 1833 cuando tenía 17 años.",
            "Babbage la llamaba «la Encantadora de Números». También mantuvo relación con la matemática Mary Somerville, su tutora, y con el matemático Augustus De Morgan.",
        ],
    ],
    [
        "titulo" => "3. ¿En qué trabajaban?",
        "imagen" => "img/maquina-analitica.svg",
        "alt" => "Esquema de la máquina analítica de Babbage",
        "texto" => [
            "Babbage diseñó primero la máquina diferencial (para calcular tablas numéricas) y después la máquina analítica, una calculadora mecánica de propósito general.",
            "La máquina analítica tenía las partes de un ordenador moderno: una unidad de cálculo (el «molino», equivalente a la CPU), una memoria (el «almacén»), entrada de datos e instrucciones mediante tarjetas perforadas (como el telar de Jacquard) y salida a impresora.",
            "En 1843 Ada tradujo al inglés un artículo del ingeniero italiano Luigi Menabrea sobre la máquina analítica y le añadió unas notas (de la A a la G) que triplicaban la extensión del original.",
        ],
    ],
    [
        "titulo" => "4. ¿Qué inventó y por qué es tan importante para nosotros?",
        "imagen" => "img/nota-g.svg",
        "alt" => "Diagrama del algoritmo de la Nota G para los números de Bernoulli",
        "texto" => [
            "En la Nota G escribió un algoritmo para que la máquina analítica calculara los números de Bernoulli. Es considerado el primer programa informático de la historia: incluía variables, operaciones paso a paso y un bucle que se repetía.",
            "Además, intuyó que la máquina no solo serviría para hacer cálculos: podría manipular cualquier símbolo (letras, notas musicales…) si se codificaba adecuadamente. Es la idea de ordenador de propósito general en la que se basa toda la informática actual.",
            "Por eso es tan importante para quienes programamos: fue la primera en pensar en el software. En su honor, el Departamento de Defensa de EE. UU. llamó «Ada» a un lenguaje de programación (1980) y cada segundo martes de octubre se celebra el Día de Ada Lovelace para dar visibilidad a las mujeres en la ciencia y la tecnología.",
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?></title>
    <style>
        body { font-family: Georgia, serif; max-width: 900px; margin: 0 auto; padding: 1rem 2rem; background: #fbf8f2; color: #2b2b2b; line-height: 1.6; }
        header { text-align: center; border-bottom: 3px double #6b4c3b; margin-bottom: 2rem; }
        h1 { color: #6b4c3b; margin-bottom: 0; }
        section { display: flex; gap: 1.5rem; align-items: flex-start; margin-bottom: 2.5rem; }
        section:nth-of-type(even) { flex-direction: row-reverse; }
        section img { width: 240px; flex-shrink: 0; border: 1px solid #ccc; background: #fff; }
        h2 { color: #6b4c3b; margin-top: 0; }
        footer { text-align: center; font-size: .9rem; color: #777; border-top: 1px solid #ccc; padding-top: 1rem; }
        @media (max-width: 640px) { section, section:nth-of-type(even) { flex-direction: column; } section img { width: 100%; } }
    </style>
</head>
<body>
<header>
    <h1><?= htmlspecialchars($titulo) ?></h1>
    <p><?= htmlspecialchars($subtitulo) ?></p>
</header>
<main>
    <?php foreach ($secciones as $seccion): ?>
        <section>
            <img src="<?= $seccion["imagen"] ?>" alt="<?= htmlspecialchars($seccion["alt"]) ?>">
            <div>
                <h2><?= htmlspecialchars($seccion["titulo"]) ?></h2>
                <?php foreach ($seccion["texto"] as $parrafo): ?>
                    <p><?= htmlspecialchars($parrafo) ?></p>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>
<footer>
    Página generada en el servidor con PHP <?= PHP_VERSION ?> el <?= date("d/m/Y H:i") ?>
</footer>
</body>
</html>
