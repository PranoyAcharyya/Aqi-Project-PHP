<?php 

require __DIR__.'/Inc/function.inc.php';

$cities = json_decode(
    file_get_contents(__DIR__.'/../data/index.json'),true
);



 ?>
<?php require __DIR__.'/Views/header.php' ?>
<?php require __DIR__.'/Views/Banner.php' ?>  

<section class="container  mx-auto px-4 py-8">
<ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
  <?php foreach($cities as $city): ?>
    <li>
      <a href="City.php?<?php echo http_build_query(['city' => $city['city']]); ?>"
         class="block rounded-xl overflow-hidden shadow hover:shadow-lg transition bg-white">
        
        <!-- City Image -->
        <img src="<?php echo e($city['img']); ?>" alt="<?php echo e($city['city']); ?>" 
             class="h-40 w-full object-cover">
        
        <!-- Card Content -->
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-900">
            <?php echo e($city['city']); ?>
          </h3>
          <p class="text-sm text-gray-600">
            <?php echo e($city['country']); ?> 
            <span class="ml-1"><?php echo e($city['flag']); ?></span>
          </p>
        </div>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
</section>







<?php require __DIR__.'/Views/Footer.php' ?>

</body>
</html>