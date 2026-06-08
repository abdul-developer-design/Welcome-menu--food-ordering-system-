
function updateFoodInput() {
    const foodSelect = document.getElementById('foodSelect');
    const foodInput = document.getElementById('foodInput');
    const selectedText = foodSelect.options[foodSelect.selectedIndex].value;
    
    foodInput.value = selectedText;
    calculateTotal();
}

function togglePositionInput() {
    let select = document.getElementById('positionSelect');
    let input = document.getElementById('positionDynamicInput');
    let value = select.value;
    
    if (value === 'inside') {
        input.placeholder = "Enter table / Member number:";
        input.value = ""; 
        
    } 
    else if (value === "outside") {
        input.placeholder = "Enter street / home address:";
        input.value = ""; 
    }
    else{
        input.placeholder = "";
        input.value = ""; 
    }    
}

function calculateTotal() {
    const foodSelect = document.getElementById('foodSelect');
    const totalPriceDisplay = document.getElementById('totalPriceDisplay');
    const totalPriceInput = document.getElementById('totalPriceInput');
    
    const selectedOption = foodSelect.options[foodSelect.selectedIndex];
    const price = parseInt(selectedOption.getAttribute('data-price')) || 0;
    
    if (price === 0) {
        totalPriceDisplay.innerText = "Tsh 0 /=";
    } else {
        totalPriceDisplay.innerText = "Tsh " + price.toLocaleString() + " /=";
    }
    
    totalPriceInput.value = price;
}
