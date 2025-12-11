package tests;

import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import org.testng.annotations.Test;
import pages.*;
import utils.DriverManager;
import utils.TestUtils;

/**
 * End-to-End test cases for complete order flow
 */
public class OrderFlowTest extends BaseTest {

    private DashboardPage dashboardPage;

    @BeforeMethod
    public void loginBeforeTest() {
        driver.get(baseUrl + "/login");
        LoginPage loginPage = new LoginPage(driver);
        
        String email = DriverManager.getProperty("test.email");
        String password = DriverManager.getProperty("test.password");
        
        dashboardPage = loginPage.login(email, password);
        
        try {
            Thread.sleep(2000);
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
    }

    @Test(priority = 1, description = "Complete end-to-end order flow with all steps")
    public void testCompleteOrderFlow() {
        System.out.println("=== Starting Complete Order Flow Test ===");
        
        // Step 1: Add product to cart
        System.out.println("Step 1: Adding product to cart...");
        dashboardPage.addFirstProductToCart();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(dashboardPage.isCartBadgeVisible(), "Cart badge should be visible");
        System.out.println("✓ Product added to cart");
        
        // Step 2: Go to checkout
        System.out.println("Step 2: Going to checkout...");
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(checkoutPage.isCheckoutPageLoaded(), "Checkout page should load");
        Assert.assertTrue(checkoutPage.getCartItemCount() > 0, "Cart should have items");
        System.out.println("✓ Checkout page loaded");
        
        // Step 3: Proceed to shipping
        System.out.println("Step 3: Proceeding to shipping...");
        ShippingPage shippingPage = checkoutPage.proceedToShipping();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(shippingPage.isShippingPageLoaded(), "Shipping page should load");
        System.out.println("✓ Shipping page loaded");
        
        // Step 4: Fill shipping information
        System.out.println("Step 4: Filling shipping information...");
        String fullName = "John Doe";
        String email = TestUtils.generateRandomEmail();
        String phone = TestUtils.generateRandomPhone();
        String address = "123 Test Street, Brgy. Sample";
        String city = "Lapu-Lapu City";
        String province = "Cebu";
        String zipCode = "6015";
        
        PaymentPage paymentPage = shippingPage.fillShippingFormAndContinue(
            fullName, email, phone, address, city, province, zipCode
        );
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(paymentPage.isPaymentPageLoaded(), "Payment page should load");
        System.out.println("✓ Shipping information filled and submitted");
        
        // Step 5: Select payment method and place order
        System.out.println("Step 5: Selecting payment and placing order...");
        OrderCompletePage orderCompletePage = paymentPage.completeOrderWithPayment("cash");
        try { Thread.sleep(3000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(orderCompletePage.isOrderCompletePageLoaded(), 
                         "Order complete page should load");
        System.out.println("✓ Order placed successfully");
        
        // Step 6: Verify order completion
        System.out.println("Step 6: Verifying order completion...");
        Assert.assertTrue(orderCompletePage.isOrderNumberDisplayed(), 
                         "Order number should be displayed");
        
        String orderNumber = orderCompletePage.getOrderNumber();
        System.out.println("Order Number: " + orderNumber);
        Assert.assertFalse(orderNumber.isEmpty(), "Order number should not be empty");
        
        System.out.println("=== Complete Order Flow Test PASSED ===");
    }

    @Test(priority = 2, description = "Test order flow with PayPal payment")
    public void testOrderWithPayPal() {
        System.out.println("=== Testing Order with PayPal ===");
        
        dashboardPage.addFirstProductToCart();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        ShippingPage shippingPage = checkoutPage.proceedToShipping();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        PaymentPage paymentPage = shippingPage.fillShippingFormAndContinue(
            "Jane Smith", TestUtils.generateRandomEmail(), TestUtils.generateRandomPhone(),
            "456 Sample Ave", "Cebu City", "Cebu", "6000"
        );
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        OrderCompletePage orderCompletePage = paymentPage.completeOrderWithPayment("paypal");
        try { Thread.sleep(3000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(orderCompletePage.isOrderCompletePageLoaded(), 
                         "Order should complete with PayPal payment");
        System.out.println("✓ Order completed with PayPal");
    }

    @Test(priority = 3, description = "Test order flow with GCash payment")
    public void testOrderWithGCash() {
        System.out.println("=== Testing Order with GCash ===");
        
        dashboardPage.addFirstProductToCart();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        ShippingPage shippingPage = checkoutPage.proceedToShipping();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        PaymentPage paymentPage = shippingPage.fillShippingFormAndContinue(
            "Maria Garcia", TestUtils.generateRandomEmail(), TestUtils.generateRandomPhone(),
            "789 Main Road", "Mandaue City", "Cebu", "6014"
        );
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        OrderCompletePage orderCompletePage = paymentPage.completeOrderWithPayment("gcash");
        try { Thread.sleep(3000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(orderCompletePage.isOrderCompletePageLoaded(), 
                         "Order should complete with GCash payment");
        System.out.println("✓ Order completed with GCash");
    }

    @Test(priority = 4, description = "Test adding multiple products and completing order")
    public void testMultipleProductsOrder() {
        System.out.println("=== Testing Order with Multiple Products ===");
        
        // Add multiple products
        dashboardPage.addProductToCart(0);
        try { Thread.sleep(1500); } catch (InterruptedException e) {}
        
        dashboardPage.addProductToCart(1);
        try { Thread.sleep(1500); } catch (InterruptedException e) {}
        
        int cartCount = dashboardPage.getCartItemCount();
        Assert.assertTrue(cartCount >= 2, "Cart should contain at least 2 items");
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(checkoutPage.getCartItemCount() >= 2, 
                         "Checkout page should show multiple items");
        
        ShippingPage shippingPage = checkoutPage.proceedToShipping();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        PaymentPage paymentPage = shippingPage.fillShippingFormAndContinue(
            "Multiple Items Buyer", TestUtils.generateRandomEmail(), TestUtils.generateRandomPhone(),
            "999 Bundle St", "Talisay City", "Cebu", "6045"
        );
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        OrderCompletePage orderCompletePage = paymentPage.completeOrderWithPayment("cash");
        try { Thread.sleep(3000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(orderCompletePage.isOrderCompletePageLoaded(), 
                         "Order should complete with multiple products");
        System.out.println("✓ Order completed with multiple products");
    }
}
