package pages;

import org.openqa.selenium.By;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.ui.ExpectedConditions;

import java.util.List;

/**
 * Page Object Model for Dashboard Page
 */
public class DashboardPage extends BasePage {

    // Web Elements
    @FindBy(xpath = "//a[@href='/checkout' or contains(@href, 'checkout')]//img[contains(@src, 'Bag')]")
    private WebElement cartIcon;

    @FindBy(id = "cartBadge")
    private WebElement cartBadge;

    @FindBy(xpath = "//div[contains(@class, 'product-card') or contains(@class, 'product')]")
    private List<WebElement> productCards;

    @FindBy(xpath = "//button[contains(text(), 'Add to Cart') or contains(@onclick, 'addToCart')]")
    private List<WebElement> addToCartButtons;

    @FindBy(xpath = "//img[@alt='RFM Logo']")
    private WebElement logo;

    @FindBy(xpath = "//form//button[contains(text(), 'Log Out')]")
    private WebElement logoutButton;

    @FindBy(xpath = "//div[contains(@class, 'notification') or contains(text(), 'Added to cart')]")
    private WebElement addToCartNotification;

    // Constructor
    public DashboardPage(WebDriver driver) {
        super(driver);
    }

    // Actions
    public boolean isDashboardLoaded() {
        try {
            wait.until(ExpectedConditions.visibilityOf(logo));
            return logo.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public int getProductCount() {
        return productCards.size();
    }

    public void addProductToCart(int productIndex) {
        wait.until(ExpectedConditions.elementToBeClickable(addToCartButtons.get(productIndex)));
        addToCartButtons.get(productIndex).click();
        
        // Wait for notification to appear
        try {
            wait.until(ExpectedConditions.visibilityOf(addToCartNotification));
            Thread.sleep(1000); // Wait for animation
        } catch (Exception e) {
            // Notification might not appear in all cases
        }
    }

    public void addFirstProductToCart() {
        addProductToCart(0);
    }

    public CheckoutPage goToCheckout() {
        wait.until(ExpectedConditions.elementToBeClickable(cartIcon));
        cartIcon.click();
        return new CheckoutPage(driver);
    }

    public int getCartItemCount() {
        try {
            wait.until(ExpectedConditions.visibilityOf(cartBadge));
            String badgeText = cartBadge.getText();
            return Integer.parseInt(badgeText);
        } catch (Exception e) {
            return 0;
        }
    }

    public boolean isCartBadgeVisible() {
        try {
            return cartBadge.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public void logout() {
        logoutButton.click();
    }
}
