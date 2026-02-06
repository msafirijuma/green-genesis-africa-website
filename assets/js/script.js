// Stats Counter Animation
const counters = document.querySelectorAll('.counter');
const speed = 10

counters.forEach(counter => {
  const target = +counter.getAttribute('data-target');
  console.log(target);
  let count = 0;
  const increment = target / speed; // speed of counting

  const updateCount = () => {
    if (count < target) {
      count += increment;
      counter.innerText = Math.ceil(count) + (target === 30 ? '%' : '');
      setTimeout(updateCount, 10);
    } else {
      counter.innerText = target + (target === 30 ? '%' : '+');
    }
  };

  // Trigger when section visible (optional with IntersectionObserver)
  const observer = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting) updateCount();
  });
  observer.observe(counter);
});


// Dynamic SVG Timeline
const timelineContainer = document.querySelector('.timeline-container');
const timelineSvg = document.getElementById('timelineSvg');
const timelinePath = document.getElementById('timelinePath');

if (timelineContainer && timelineSvg && timelinePath) {
  function updateSvg() {
    const height = timelineContainer.offsetHeight;
    timelineSvg.setAttribute('viewBox', `0 0 100 ${height}`);
    timelineSvg.setAttribute('height', height);
    timelinePath.setAttribute('d', `M 50 0 L 50 ${height}`);
    const length = height; // Approximate length
    timelinePath.setAttribute('stroke-dasharray', length);
    timelinePath.setAttribute('stroke-dashoffset', length);
  }

  updateSvg();
  window.addEventListener('resize', updateSvg);

  // Trigger drawing when visible
  const observer = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting) {
      timelinePath.style.animationPlayState = 'running';
    }
  }, { threshold: 0.1 });

  observer.observe(timelineContainer);
}

// Contact Form Validation
document.getElementById('contactForm').addEventListener('submit', function(e) {
  let isValid = true;
  const form = e.target;

  // Name
  const name = form.name;
  if (name.value.trim().length < 2 || name.value.trim().length > 100) {
    name.classList.add('is-invalid');
    isValid = false;
  } else {
    name.classList.remove('is-invalid');
  }

  // Email
  const email = form.email;
  if (!email.checkValidity()) {
    email.classList.add('is-invalid');
    isValid = false;
  } else {
    email.classList.remove('is-invalid');
  }

  // Phone (basic pattern)
  const phone = form.phone;
  if (!phone.checkValidity()) {
    phone.classList.add('is-invalid');
    isValid = false;
  } else {
    phone.classList.remove('is-invalid');
  }

  // Message
  const message = form.message;
  if (message.value.trim().length < 10 || message.value.trim().length > 1000) {
    message.classList.add('is-invalid');
    isValid = false;
  } else {
    message.classList.remove('is-invalid');
  }

  if (!isValid) {
    e.preventDefault();
    // Optional: scroll to first error
    document.querySelector('.is-invalid').scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
});