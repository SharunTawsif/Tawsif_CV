<?php
require_once __DIR__ . '/data.php';
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo h($PROFILE['name']); ?> — Portfolio</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">


<header class="bg-gradient-to-r from-blue-300 via-purple-600 to-blue-300 text-white">
  <div class="max-w-6xl mx-auto px-6 py-12 flex flex-col md:flex-row md:items-center md:justify-between gap-8">

    <div>
      <h1 class="text-4xl font-extrabold"><?php echo h($PROFILE['name']); ?></h1>
      <p class="mt-2 text-lg text-indigo-100"><?php echo h($PROFILE['tagline']); ?></p>
      <div class="mt-4 flex flex-wrap gap-4">
        <?php foreach ($PROFILE['links'] as $label => $url): ?>
          <a href="<?php echo h($url); ?>" target="_blank"
             class="px-4 py-2 rounded-full bg-white/20 hover:bg-white/30 text-sm font-medium transition">
            <?php echo h($label); ?>
          </a>
        <?php endforeach; ?>
        <?php if (!empty($PROFILE['resume_url'])): ?>
          <a href="<?php echo h($PROFILE['resume_url']); ?>" target="_blank"
             class="px-4 py-2 rounded-full bg-yellow-400 text-gray-900 font-semibold shadow hover:bg-yellow-300">
            Resume
          </a>
        <?php endif; ?>
      </div>
    </div>

<div class="flex-shrink-0">
  <?php if (!empty($PROFILE['photo'])): ?>
    <img src="<?php echo h($PROFILE['photo']); ?>" 
         alt="Profile photo"
         class="h-40 w-40 rounded-full ring-4 ring-white/60 object-cover shadow-xl" />
  <?php else: ?>
    <div class="h-40 w-40 rounded-full ring-4 ring-white/60 grid place-items-center text-white/80 text-sm shadow-xl">
      Your Photo
    </div>
  <?php endif; ?>
</div>

</header>


<main class="max-w-6xl mx-auto px-6 py-12 space-y-20">

  <section id="about">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">About Me</h2>
    <p class="leading-7 text-gray-700 bg-white rounded-xl p-6 shadow">
      <?php echo nl2br(h($PROFILE['about'])); ?>
    </p>
  </section>


  <section id="skills">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">Skills</h2>
    <div class="flex flex-wrap gap-3">
      <?php foreach ($SKILLS as $i => $skill): ?>
        <span class="px-4 py-1 rounded-full text-sm font-medium text-white shadow
                     <?php echo ['bg-indigo-500','bg-purple-500','bg-pink-500','bg-green-500','bg-blue-500'][$i % 5]; ?>">
          <?php echo h($skill); ?>
        </span>
      <?php endforeach; ?>
    </div>
  </section>

 
  <section id="projects">
    <h2 class="text-2xl font-bold mb-6 text-indigo-700">Projects</h2>
    <div class="grid md:grid-cols-2 gap-8">
      <?php foreach ($PROJECTS as $p): ?>
        <article class="bg-white rounded-2xl p-6 shadow hover:shadow-lg transition">
          <h3 class="text-lg font-semibold text-gray-800"><?php echo h($p['title']); ?></h3>
          <p class="text-sm text-gray-500"><?php echo h($p['year']); ?></p>
          <p class="mt-3 text-gray-700"><?php echo h($p['summary']); ?></p>
          <div class="mt-3 flex flex-wrap gap-2">
            <?php foreach (($p['tech'] ?? []) as $t): ?>
              <span class="px-2 py-0.5 bg-gray-100 rounded text-xs"><?php echo h($t); ?></span>
            <?php endforeach; ?>
          </div>
          <div class="mt-4 flex gap-4 text-sm">
            <?php if (!empty($p['code'])): ?><a href="<?php echo h($p['code']); ?>" target="_blank" class="text-indigo-600 hover:underline">Source</a><?php endif; ?>
            <?php if (!empty($p['demo'])): ?><a href="<?php echo h($p['demo']); ?>" target="_blank" class="text-pink-600 hover:underline">Demo</a><?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>


  <section id="experience">
    <h2 class="text-2xl font-bold mb-6 text-indigo-700">Experience</h2>
    <div class="space-y-6">
      <?php foreach ($EXPERIENCE as $job): ?>
        <div class="bg-white rounded-2xl p-6 shadow hover:shadow-md transition">
          <div class="flex items-center justify-between">
            <h3 class="font-semibold text-gray-800"><?php echo h($job['role']); ?> — <?php echo h($job['company']); ?></h3>
            <span class="text-xs text-gray-500"><?php echo h($job['period']); ?></span>
          </div>
          <p class="text-sm text-gray-600"><?php echo h($job['location']); ?></p>
          <ul class="mt-3 list-disc list-inside text-gray-700">
            <?php foreach ($job['highlights'] as $h): ?><li><?php echo h($h); ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </section>


  <section id="education">
    <h2 class="text-2xl font-bold mb-6 text-indigo-700">Education</h2>
    <div class="space-y-6">
      <?php foreach ($EDUCATION as $ed): ?>
        <div class="bg-white rounded-2xl p-6 shadow hover:shadow-md transition flex justify-between items-center">
          <div>
            <h3 class="font-semibold text-gray-800"><?php echo h($ed['degree']); ?></h3>
            <p class="text-sm text-gray-600"><?php echo h($ed['institution']); ?></p>
          </div>
          <span class="text-xs text-gray-500"><?php echo h($ed['period']); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="contact">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">Contact Me</h2>
    <form action="contact.php" method="POST" class="bg-white rounded-2xl p-6 shadow space-y-4 max-w-xl">
      <input type="text" name="name" placeholder="Your Name" required class="w-full border rounded-lg px-3 py-2">
      <input type="email" name="email" placeholder="Your Email" required class="w-full border rounded-lg px-3 py-2">
      <textarea name="message" rows="5" placeholder="Message" required class="w-full border rounded-lg px-3 py-2"></textarea>
      <button class="px-6 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-500">Send</button>
    </form>
  </section>

</main>


<footer class="bg-gradient-to-r from-blue-300 via-purple-600 to-blue-300 text-white mt-12">
  <div class="max-w-6xl mx-auto px-6 py-6 text-center text-sm">
    © <?php echo date('Y'); ?> <?php echo h($PROFILE['name']); ?>. All rights reserved.
  </div>
</footer>

</body>
</html>
