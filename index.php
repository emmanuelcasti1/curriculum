<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>CV - Emmanuel Castillo</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'data.php'; ?>

    <main class="cv-container">
       <!--  <button onclick="window.print()" class="btn-print">Descargar PDF</button> -->
        <header class="cv-header">
            <h1 class="cv-name"><?= $name ?></h1>
            <h2 class="cv-title">Ingeniero de Sistemas</h2>
        </header>

        <section class="cv-section about-me">
            <h3 class="section-title">Perfil Profesional</h3>
            <p><?= $aboutMe ?></p>
        </section>

        <section class="cv-section two-columns">
            <div class="column">
                <h3 class="section-title">Lenguajes</h3>
                <ul class="tag-list">
                    <?php foreach ($lenguages as $lenguage): ?>
                        <li><?= $lenguage ?></li>
                    <?php endforeach ?>
                </ul>

                <h3 class="section-title">Frameworks</h3>
                <ul class="tag-list">
                    <?php foreach ($frameWorks as $framework): ?>
                        <li><?= $framework ?></li>
                    <?php endforeach ?>
                </ul>

                <h3 class="section-title">Habilidades</h3>
                <ul class="tag-list">
                    <?php foreach ($skills as $skill): ?>
                        <li><?= $skill ?></li>
                    <?php endforeach ?>
                </ul>
            </div>

            <div class="column">
                <h3 class="section-title">Educación</h3>
                <?php foreach ($educacion as $edu): ?>
                    <div class="edu-item">
                        <p class="edu-year"><?= $edu['anio'] ?></p>
                        <h4 class="edu-title"><?= $edu['titulo'] ?></h4>
                        <h5 class="edu-inst"><?= $edu['institucion'] ?></h5>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="cv-section">
            <h3 class="section-title">Experiencia</h3>
            <?php foreach ($experiencia as $exp): ?>
                <div class="exp-item">
                    <h4 class="exp-role"><?= $exp['cargo'] ?></h4>
                    <p class="exp-meta"><?= $exp['empresa'] ?> | <?= $exp['periodo'] ?></p>
                    <p><?= $exp['descripcion'] ?></p>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

</body>

</html>