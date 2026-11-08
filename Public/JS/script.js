document.addEventListener('DOMContentLoaded', () => {
  const cartCountElement = document.getElementById('cart-count');
  let cartCount = cartCountElement ? Number(cartCountElement.textContent.trim()) : 0;

  document.querySelectorAll('.add-to-cart-btn').forEach((button) => {
    button.dataset.defaultText = button.textContent.trim();

    button.addEventListener('click', () => {
      cartCount += 1;

      if (cartCountElement) {
        cartCountElement.textContent = cartCount;
      }

      const originalText = button.dataset.defaultText;
      button.textContent = '✓ Ditambahkan!';
      button.classList.add('added');

      setTimeout(() => {
        button.textContent = originalText;
        button.classList.remove('added');
      }, 1500);
    });
  });

  document.querySelectorAll('.payment-option').forEach((option) => {
    option.addEventListener('click', () => {
      document.querySelectorAll('.payment-option').forEach((item) => item.classList.remove('selected'));
      option.classList.add('selected');
    });
  });
});