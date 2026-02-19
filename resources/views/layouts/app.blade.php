<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
    <!-- Bootstrap Link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- FontAwesome Link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS Link -->
     <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>


    <main>
        @yield('content')
    </main>



<!-- Bootstrap Link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>
function setupDropdown(switcherClass, btnClass, listClass, textClass) {
  const switcher = document.querySelector(switcherClass);
  const btn = switcher.querySelector(btnClass);
  const list = switcher.querySelector(listClass);

  btn.addEventListener('click', e => {
    e.stopPropagation();
    list.style.display = list.style.display === 'block' ? 'none' : 'block';
    switcher.classList.toggle('active');
  });

  document.addEventListener('click', () => {
    list.style.display = 'none';
    switcher.classList.remove('active');
  });

  list.querySelectorAll('li a').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const selectedText = link.querySelector(textClass)?.textContent || link.textContent;
      switcher.querySelector(textClass).textContent = selectedText;
      list.style.display = 'none';
      switcher.classList.remove('active');
      // Optional: trigger redirect or currency/language change
      if(link.href && link.href !== "#") window.location.href = link.href;
    });
  });
}

// Setup both language and currency dropdowns
setupDropdown('.lang-switcher', '.lang-btn', '.lang-list', '.lang-text');
setupDropdown('.currency-switcher', '.currency-btn', '.currency-list', '.currency-text');
</script>



</body>
</html>
