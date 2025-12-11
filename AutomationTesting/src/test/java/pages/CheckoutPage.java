package pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.ui.ExpectedConditions;

import java.util.List;

/**
 * Page Object Model for Checkout Page
 */
public class CheckoutPage extends BasePage {

    // Web Elements
    @FindBy(xpath = "//h2[contains(text(), 'ALL ITEMS')]")
    private WebElement allItemsHeader;

    @FindBy(xpath = "//div[contains(@class, 'cart-item')]")
    private List<WebElement> cartItems;

    @FindBy(xpath = "//button[contains(text(), 'Proceed to Shipping') or contains(@onclick, 'proceedToShipping')]")
    private WebElement proceedToShippingButton;

    @FindBy(xpath = "//button[contains(@class, 'qty-btn') and contains(text(), '+')]")
    private List<WebElement> increaseQuantityButtons;

    @FindBy(xpath = "//button[contains(@class, 'qty-btn') and contains(text(), '-')]")
    private List<WebElement> decreaseQuantityButtons;

    @FindBy(xpath = "//button[contains(@onclick, 'removeItem')]")
    private List<WebElement> removeItemButtons;

    @FindBy(xpath = "//input[contains(@class, 'qty-input')]")
    private List<WebElement> quantityInputs;

    @FindBy(xpath = "//div[contains(@class, 'total-price')]//following-sibling::div")
    private WebElement totalPrice;

    @FindBy(xpath = "//div[contains(text(), 'Your cart is empty')]")
    private WebElement emptyCartMessage;

    // Constructor
    public CheckoutPage(WebDriver driver) {
        super(driver);
    }

    // Actions
    public boolean isCheckoutPageLoaded() {
        try {
            wait.until(ExpectedConditions.visibilityOf(allItemsHeader));
            return allItemsHeader.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public int getCartItemCount() {
        return cartItems.size();
    }

    public boolean isCartEmpty() {
        try {
            return emptyCartMessage.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public void increaseQuantity(int itemIndex) {
        wait.until(ExpectedConditions.elementToBeClickable(increaseQuantityButtons.get(itemIndex)));
        increaseQuantityButtons.get(itemIndex).click();
        try {
            Thread.sleep(1000); // Wait for update
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
    }

    public void decreaseQuantity(int itemIndex) {
        wait.until(ExpectedConditions.elementToBeClickable(decreaseQuantityButtons.get(itemIndex)));
        decreaseQuantityButtons.get(itemIndex).click();
        try {
            Thread.sleep(1000); // Wait for update
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
    }

    public void removeItem(int itemIndex) {
        wait.until(ExpectedConditions.elementToBeClickable(removeItemButtons.get(itemIndex)));
        removeItemButtons.get(itemIndex).click();
        
        // Handle alert if present
        try {
            driver.switchTo().alert().accept();
            Thread.sleep(1000);
        } catch (Exception e) {
            // No alert present
        }
    }

    public int getItemQuantity(int itemIndex) {
        String quantity = quantityInputs.get(itemIndex).getAttribute("value");
        return Integer.parseInt(quantity);
    }

    public ShippingPage proceedToShipping() {
        wait.until(ExpectedConditions.elementToBeClickable(proceedToShippingButton));
        proceedToShippingButton.click();
        return new ShippingPage(driver);
    }

    public boolean isProceedButtonEnabled() {
        return proceedToShippingButton.isEnabled();
    }

    public String getTotalPrice() {
        return totalPrice.getText();
    }
}
