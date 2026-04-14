AOS.init({ duration: 1000, once: true });

// Counter animation
document.querySelectorAll('.counter').forEach(counter => {
  const target = +counter.getAttribute('data-target');
  let count = 0;
  const update = () => {
    const inc = target / 80;
    if (count < target) {
      count += inc;
      counter.innerText = Math.ceil(count);
      requestAnimationFrame(update);
    } else {
      counter.innerText = target;
    }
  };
  update();
});