<?php    
include 'layouts/top_layout.php';

if(empty($_SESSION['user_id'])){
    header("Location: index.php");
    die;
}

if(!isset($_GET['order_id']) || empty($_GET['order_id'])){
    $_SESSION['error'] = "Order ID is required";
    header("Location: index.php");
    die;
}

$user_id = $_SESSION['user_id'];
$order_id = intval($_GET['order_id']);

$order_sql = "SELECT o.*, oi.product_id, oi.quantity, oi.price, p.product_name, p.product_image 
              FROM orders o 
              LEFT JOIN order_items oi ON o.id = oi.order_id 
              LEFT JOIN products p ON oi.product_id = p.id 
              WHERE o.id = '$order_id' AND o.user_id = '$user_id'";
$order_result = $conn->query($order_sql);

if($order_result->num_rows == 0){
    $_SESSION['error'] = "Order not found";
    header("Location: index.php");
    die;
}

$order = null;
$order_items = [];
while($row = $order_result->fetch_assoc()){
    if($order === null){
        $order = [
            'id' => $row['id'],
            'total_amount' => $row['total_amount'],
            'shipping_address' => $row['shipping_address'],
            'city' => $row['city'],
            'postal_code' => $row['postal_code'],
            'notes' => $row['notes'],
            'status' => $row['status'],
            'created_at' => $row['created_at']
        ];
    }
    $order_items[] = [
        'product_id' => $row['product_id'],
        'product_name' => $row['product_name'],
        'product_image' => $row['product_image'],
        'quantity' => $row['quantity'],
        'price' => $row['price']
    ];
}

?>

<style>
.payment-container {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
}

.payment-form {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.section-title {
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
}

.order-info {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
}

.order-info h3 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 18px;
}

.order-info p {
    margin: 5px 0;
    color: #666;
    font-size: 14px;
}

.payment-methods {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 25px;
}

.payment-method {
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-method:hover {
    border-color: #ff6600;
}

.payment-method.selected {
    border-color: #ff6600;
    background: #fff5f0;
}

.payment-method input[type="radio"] {
    display: none;
}

.payment-method-icon {
    font-size: 24px;
    margin-bottom: 10px;
}

.payment-method-title {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.payment-method-desc {
    font-size: 12px;
    color: #666;
}

.payment-forms {
    display: none;
    margin-bottom: 25px;
}

.payment-forms.active {
    display: block;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

.form-row.single {
    grid-template-columns: 1fr;
}

.provider-select {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 20px;
}

.provider-option {
    border: 2px solid #ddd;
    border-radius: 6px;
    padding: 15px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
}

.provider-option:hover {
    border-color: #ff6600;
}

.provider-option.selected {
    border-color: #ff6600;
    background: #fff5f0;
}

.provider-option input[type="radio"] {
    display: none;
}

.provider-logo {
    font-size: 20px;
    margin-bottom: 5px;
}

.provider-name {
    font-size: 12px;
    font-weight: 500;
    color: #333;
}

.card-input-group {
    position: relative;
    margin-bottom: 20px;
}

.card-input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.card-input:focus {
    outline: none;
    border-color: #ff6600;
}

.card-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #666;
}

.expiry-cvv-group {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 15px;
}

.input-error {
    border-color: #e74c3c !important;
}

.error-text {
    color: #e74c3c;
    font-size: 12px;
    margin-top: 5px;
    display: none;
}

.error-text.show {
    display: block;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: #ff6600;
}

.order-summary {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.summary-item:last-child {
    border-bottom: none;
    margin-bottom: 20px;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 25px;
}

.pay-btn {
    width: 100%;
    padding: 15px;
    background-color: #28a745;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.pay-btn:hover {
    background-color: #218838;
}

.product-item {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.product-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

.product-details {
    flex: 1;
}

.product-details h4 {
    margin: 0 0 5px 0;
    font-size: 14px;
    color: #333;
}

.product-details p {
    margin: 0;
    font-size: 14px;
    color: #777;
}

.product-quantity {
    font-size: 14px;
    color: #555;
}

.error-message {
    color: #e74c3c;
    font-size: 14px;
    margin-top: 5px;
}

.success-message {
    color: #28a745;
    font-size: 14px;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .payment-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .payment-methods {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="payment-container">
    <!-- Payment Form -->
    <div class="payment-form">
        <h2 class="section-title">Payment Details</h2>
        
        <!-- Order Information -->
        <div class="order-info">
            <h3>Order #<?php echo $order['id']; ?></h3>
            <p><strong>Status:</strong> <?php echo ucfirst($order['status']); ?></p>
            <p><strong>Shipping Address:</strong> <?php echo $order['shipping_address']; ?>, <?php echo $order['city']; ?></p>
            <p><strong>Postal Code:</strong> <?php echo $order['postal_code']; ?></p>
            <?php if(!empty($order['notes'])): ?>
            <p><strong>Notes:</strong> <?php echo $order['notes']; ?></p>
            <?php endif; ?>
        </div>
        
        <form action="controller/payment_controller.php" method="post" id="paymentForm">
            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
            
            <!-- Payment Methods -->
            <div class="payment-methods">
                <div class="payment-method" onclick="selectPaymentMethod('mobile_money')">
                    <input type="radio" name="payment_method" value="mobile_money" id="mobile_money" required>
                    <div class="payment-method-icon">📱</div>
                    <div class="payment-method-title">Mobile Money</div>
                    <div class="payment-method-desc">Tigo Pesa, M-Pesa, Airtel Money</div>
                </div>
                
                <div class="payment-method" onclick="selectPaymentMethod('card')">
                    <input type="radio" name="payment_method" value="card" id="card" required>
                    <div class="payment-method-icon">💳</div>
                    <div class="payment-method-title">Credit/Debit Card</div>
                    <div class="payment-method-desc">Visa, Mastercard, etc.</div>
                </div>
            </div>
            
            <!-- Mobile Money Form -->
            <div id="mobileMoneyForm" class="payment-forms">
                <div class="form-group">
                    <label>Select Mobile Money Provider</label>
                    <div class="provider-select">
                        <div class="provider-option" onclick="selectProvider('mpesa')">
                            <input type="radio" name="mobile_provider" value="mpesa" id="mpesa">
                            <div class="provider-logo">🔴</div>
                            <div class="provider-name">M-Pesa</div>
                        </div>
                        <div class="provider-option" onclick="selectProvider('tigopesa')">
                            <input type="radio" name="mobile_provider" value="tigopesa" id="tigopesa">
                            <div class="provider-logo">🔵</div>
                            <div class="provider-name">Tigo Pesa</div>
                        </div>
                        <div class="provider-option" onclick="selectProvider('airtel')">
                            <input type="radio" name="mobile_provider" value="airtel" id="airtel">
                            <div class="provider-logo">🔴</div>
                            <div class="provider-name">Airtel Money</div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="mobile_number">Mobile Number</label>
                    <input type="tel" id="mobile_number" name="mobile_number" 
                           placeholder="Enter your mobile number (e.g., 0712345678)"
                           pattern="[0-9]{10}" maxlength="10">
                    <div class="error-text" id="mobileError">Please enter a valid 10-digit mobile number</div>
                </div>
                
                <div class="form-group">
                    <label for="mobile_transaction_ref">Transaction Reference</label>
                    <input type="text" id="mobile_transaction_ref" name="mobile_transaction_ref" 
                           placeholder="Enter transaction reference number">
                </div>
            </div>
            
            <!-- Credit Card Form -->
            <div id="cardForm" class="payment-forms">
                <div class="card-input-group">
                    <span class="card-icon">💳</span>
                    <input type="text" id="card_number" name="card_number" class="card-input" 
                           placeholder="1234 5678 9012 3456" maxlength="19"
                           pattern="[0-9\s]{13,19}">
                    <div class="error-text" id="cardError">Please enter a valid card number</div>
                </div>
                
                <div class="form-group">
                    <label for="cardholder_name">Cardholder Name</label>
                    <input type="text" id="cardholder_name" name="cardholder_name" 
                           placeholder="John Doe" pattern="[A-Za-z\s]+">
                    <div class="error-text" id="nameError">Please enter the cardholder name</div>
                </div>
                
                <div class="expiry-cvv-group">
                    <div class="form-group">
                        <label for="expiry_date">Expiry Date</label>
                        <input type="text" id="expiry_date" name="expiry_date" 
                               placeholder="MM/YY" maxlength="5" pattern="(0[1-9]|1[0-2])\/[0-9]{2}">
                        <div class="error-text" id="expiryError">Please enter a valid expiry date (MM/YY)</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" 
                               placeholder="123" maxlength="4" pattern="[0-9]{3,4}">
                        <div class="error-text" id="cvvError">Please enter a valid CVV</div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="pay-btn" id="submitBtn">Complete Payment</button>
        </form>
    </div>
    
    <!-- Order Summary -->
    <div class="order-summary">
        <h2 class="section-title">Order Summary</h2>
        
        <?php foreach ($order_items as $item): ?>
        <div class="product-item">
            <img src="controller/<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>">
            <div class="product-details">
                <h4><?php echo $item['product_name']; ?></h4>
                <p>TSH <?php echo number_format($item['price'], 2); ?></p>
            </div>
            <div class="product-quantity">
                ×<?php echo $item['quantity']; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div class="summary-item">
            <span>Subtotal</span>
            <span>TSH <?php echo number_format($order['total_amount'], 2); ?></span>
        </div>
        
        <div class="summary-item">
            <span>Shipping</span>
            <span>Free</span>
        </div>
        
        <div class="summary-total">
            <span>Total</span>
            <span>TSH <?php echo number_format($order['total_amount'], 2); ?></span>
        </div>
    </div>
</div>

<script>
let selectedPaymentMethod = '';

function selectPaymentMethod(method) {
    selectedPaymentMethod = method;
    
    document.querySelectorAll('.payment-method').forEach(el => {
        el.classList.remove('selected');
    });
    
    document.querySelectorAll('.payment-forms').forEach(form => {
        form.classList.remove('active');
    });
    
    document.getElementById(method).checked = true;
    event.currentTarget.classList.add('selected');
    
    if(method === 'mobile_money') {
        document.getElementById('mobileMoneyForm').classList.add('active');
    } else if(method === 'card') {
        document.getElementById('cardForm').classList.add('active');
    }
}

function selectProvider(provider) {
    document.querySelectorAll('.provider-option').forEach(el => {
        el.classList.remove('selected');
    });
    
    document.getElementById(provider).checked = true;
    event.currentTarget.classList.add('selected');
}

function formatCardNumber(input) {
    let value = input.value.replace(/\s/g, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    input.value = formattedValue;
}

function formatExpiryDate(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4);
    }
    input.value = value;
}

function validateForm() {
    let isValid = true;
    
    if(selectedPaymentMethod === 'mobile_money') {
        const mobileNumber = document.getElementById('mobile_number');
        const provider = document.querySelector('input[name="mobile_provider"]:checked');
        const transactionRef = document.getElementById('mobile_transaction_ref');
        
        if(!provider) {
            isValid = false;
        }
        
        if(!mobileNumber.value.match(/^[0-9]{10}$/)) {
            mobileNumber.classList.add('input-error');
            document.getElementById('mobileError').classList.add('show');
            isValid = false;
        } else {
            mobileNumber.classList.remove('input-error');
            document.getElementById('mobileError').classList.remove('show');
        }
        
        if(!transactionRef.value.trim()) {
            isValid = false;
        }
        
    } else if(selectedPaymentMethod === 'card') {
        const cardNumber = document.getElementById('card_number');
        const cardholderName = document.getElementById('cardholder_name');
        const expiryDate = document.getElementById('expiry_date');
        const cvv = document.getElementById('cvv');
        
        if(!cardNumber.value.replace(/\s/g, '').match(/^[0-9]{13,19}$/)) {
            cardNumber.classList.add('input-error');
            document.getElementById('cardError').classList.add('show');
            isValid = false;
        } else {
            cardNumber.classList.remove('input-error');
            document.getElementById('cardError').classList.remove('show');
        }
        
        if(!cardholderName.value.trim()) {
            cardholderName.classList.add('input-error');
            document.getElementById('nameError').classList.add('show');
            isValid = false;
        } else {
            cardholderName.classList.remove('input-error');
            document.getElementById('nameError').classList.remove('show');
        }
        
        if(!expiryDate.value.match(/^(0[1-9]|1[0-2])\/[0-9]{2}$/)) {
            expiryDate.classList.add('input-error');
            document.getElementById('expiryError').classList.add('show');
            isValid = false;
        } else {
            expiryDate.classList.remove('input-error');
            document.getElementById('expiryError').classList.remove('show');
        }
        
        if(!cvv.value.match(/^[0-9]{3,4}$/)) {
            cvv.classList.add('input-error');
            document.getElementById('cvvError').classList.add('show');
            isValid = false;
        } else {
            cvv.classList.remove('input-error');
            document.getElementById('cvvError').classList.remove('show');
        }
    }
    
    return isValid;
}

document.getElementById('paymentForm').addEventListener('submit', function(e) {
    if(!validateForm()) {
        e.preventDefault();
    }
});

document.getElementById('card_number').addEventListener('input', function() {
    formatCardNumber(this);
});

document.getElementById('expiry_date').addEventListener('input', function() {
    formatExpiryDate(this);
});
</script>





    <?php    
include 'layouts/bottom_layout.php'
?>
