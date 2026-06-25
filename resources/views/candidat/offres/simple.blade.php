<!DOCTYPE html>
<html>
<head>
    <title>Test Offres</title>
</head>
<body>
    <?php
    use App\Models\JobOffer;
    $offres = JobOffer::all();
    ?>
    
    <h1>Test Direct des Offres</h1>
    <p>Nombre d'offres: <?php echo count($offres); ?></p>
    
    <?php foreach($offres as $offre): ?>
        <div style="border:1px solid #ccc; margin:10px; padding:10px;">
            <strong><?php echo $offre->title; ?></strong><br>
            Lieu: <?php echo $offre->location; ?><br>
            Type: <?php echo $offre->contract_type; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>