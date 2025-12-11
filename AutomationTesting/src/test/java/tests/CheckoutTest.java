package tests;

import org.testng.Assert;
import org.testng.annotations.BeforeMethod;
import org.testng.annotations.Test;
import pages.CheckoutPage;
import pages.DashboardPage;
import pages.LoginPage;
import utils.DriverManager;

/**
 * Test cases for Cart and Checkout functionality
 */
public class CheckoutTest extends BaseTest {

    private DashboardPage dashboardPage;

    @BeforeMethod
    public void loginBeforeTest() {
        driver.get(baseUrl + "/login");
        LoginPage loginPage = new LoginPage(driver);
        
        String email = DriverManager.getProperty("test.email");
        String password = DriverManager.getProperty("test.password");
        
        dashboardPage = loginPage.login(email, password);
        
        try {
            Thread.sleep(2000); // Wait for dashboard to load
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
    }

    @Test(priority = 1, description = "Verify adding product to cart")
    public void testAddToCart() {
        int initialCount = dashboardPage.getCartItemCount();
        
        dashboardPage.addFirstProductToCart();
        
        try {
            Thread.sleep(2000); // Wait for cart to update
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
        
        int newCount = dashboardPage.getCartItemCount();
        
        Assert.assertTrue(newCount > initialCount, 
                         "Cart item count should increase after adding product");
        Assert.assertTrue(dashboardPage.isCartBadgeVisible(), 
                         "Cart badge should be visible");
        System.out.println("✓ Product added to cart successfully");
    }

    @Test(priority = 2, description = "Verify checkout page loads with items")
    public void testCheckoutPageLoad() {
        // Add a product first
        dashboardPage.addFirstProductToCart();
        
        try {
            Thread.sleep(2000);
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        
        try {
            Thread.sleep(2000);
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
        
        Assert.assertTrue(checkoutPage.isCheckoutPageLoaded(), 
                         "Checkout page should load successfully");
        Assert.assertTrue(checkoutPage.getCartItemCount() > 0, 
                         "Cart should contain items on checkout page");
        System.out.println("✓ Checkout page loaded with cart items");
    }

    @Test(priority = 3, description = "Verify increasing product quantity in cart")
    public void testIncreaseQuantity() {
        // Add product and go to checkout
        dashboardPage.addFirstProductToCart();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        int initialQuantity = checkoutPage.getItemQuantity(0);
        
        checkoutPage.increaseQuantity(0);
        
        int newQuantity = checkoutPage.getItemQuantity(0);
        
        Assert.assertEquals(newQuantity, initialQuantity + 1, 
                           "Quantity should increase by 1");
        System.out.println("✓ Product quantity increased successfully");
    }

    @Test(priority = 4, description = "Verify decreasing product quantity in cart")
    public void testDecreaseQuantity() {
        // Add product and go to checkout
        dashboardPage.addFirstProductToCart();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        // Increase quantity first so we can decrease it
        checkoutPage.increaseQuantity(0);
        int initialQuantity = checkoutPage.getItemQuantity(0);
        
        checkoutPage.decreaseQuantity(0);
        
        int newQuantity = checkoutPage.getItemQuantity(0);
        
        Assert.assertEquals(newQuantity, initialQuantity - 1, 
                           "Quantity should decrease by 1");
        System.out.println("✓ Product quantity decreased successfully");
    }

    @Test(priority = 5, description = "Verify removing item from cart")
    public void testRemoveItemFromCart() {
        // Add product and go to checkout
        dashboardPage.addFirstProductToCart();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        int initialCount = checkoutPage.getCartItemCount();
        
        checkoutPage.removeItem(0);
        
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        // Check if cart is empty or count decreased
        boolean removed = checkoutPage.isCartEmpty() || 
                         checkoutPage.getCartItemCount() < initialCount;
        
        Assert.assertTrue(removed, "Item should be removed from cart");
        System.out.println("✓ Item removed from cart successfully");
    }

    @Test(priority = 6, description = "Verify proceed to shipping button")
    public void testProceedToShipping() {
        // Add product and go to checkout
        dashboardPage.addFirstProductToCart();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        CheckoutPage checkoutPage = dashboardPage.goToCheckout();
        try { Thread.sleep(2000); } catch (InterruptedException e) {}
        
        Assert.assertTrue(checkoutPage.isProceedButtonEnabled(), 
                         "Proceed to shipping button should be enabled when cart has items");
        System.out.println("✓ Proceed to shipping button is enabled");
    }
}
