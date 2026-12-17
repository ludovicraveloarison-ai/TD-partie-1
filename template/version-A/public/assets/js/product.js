(function () {
    const qtyEl = document.getElementById('qty');
    const totalEl = document.getElementById('total');
    const decBtn = document.getElementById('dec');
    const incBtn = document.getElementById('inc');

    if (!qtyEl || !totalEl || !decBtn || !incBtn) {
        return;
    }

    let quantity = 1;
    const unitPrice = Number(totalEl.dataset.unitPrice || 90);

    function updateDisplay() {
        qtyEl.textContent = String(quantity);
        totalEl.textContent = '$' + (unitPrice * quantity).toFixed(2);
    }

    decBtn.addEventListener('click', function () {
        quantity = Math.max(1, quantity - 1);
        updateDisplay();
    });

    incBtn.addEventListener('click', function () {
        quantity = Math.min(99, quantity + 1);
        updateDisplay();
    });
})();
