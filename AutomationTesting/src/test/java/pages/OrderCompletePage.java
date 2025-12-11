package pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.ui.ExpectedConditions;

/**
 * Page Object Model for Order Complete Page
 */
public class OrderCompletePage extends BasePage {

    // Web Elements
    @FindBy(xpath = "//h1[contains(text(), 'Order Complete') or contains(text(), 'Thank You') or contains(text(), 'Success')]")
    private WebElement orderCompleteHeader;

    @FindBy(xpath = "//div[contains(@class, 'order-number') or contains(text(), 'Order Number') or contains(text(), 'Order ID')]")
    private WebElement orderNumber;

    @FindBy(xpath = "//button[contains(text(), 'Continue Shopping') or contains(text(), 'Back to Home') or @href='/dashboard']")
    private WebElement continueShoppingButton;

    @FindBy(xpath = "//div[contains(@class, 'success-icon') or contains(@class, 'checkmark')]")
    private WebElement successIcon;

    @FindBy(xpath = "//div[contains(@class, 'order-details')]")
    private WebElement orderDetails;

    @FindBy(xpath = "//p[contains(text(), 'confirmation') or contains(text(), 'email')]")
    private WebElement confirmationMessage;

    // Constructor
    public OrderCompletePage(WebDriver driver) {
        super(driver);
    }

    // Actions
    public boolean isOrderCompletePageLoaded() {
        try {
            wait.until(ExpectedConditions.visibilityOf(orderCompleteHeader));
            return orderCompleteHeader.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public boolean isSuccessIconDisplayed() {
        try {
            return successIcon.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public String getOrderNumber() {
        try {
            wait.until(ExpectedConditions.visibilityOf(orderNumber));
            String text = orderNumber.getText();
            // Extract order number from text like "Order Number: RFM20231210001"
            if (text.contains(":")) {
                return text.split(":")[1].trim();
            }
            return text;
        } catch (Exception e) {
            return "";
        }
    }

    public boolean isOrderNumberDisplayed() {
        try {
            return orderNumber.isDisplayed() && !getOrderNumber().isEmpty();
        } catch (Exception e) {
            return false;
        }
    }

    public String getConfirmationMessage() {
        try {
            return confirmationMessage.getText();
        } catch (Exception e) {
            return "";
        }
    }

    public DashboardPage continueShopping() {
        wait.until(ExpectedConditions.elementToBeClickable(continueShoppingButton));
        continueShoppingButton.click();
        return new DashboardPage(driver);
    }

    public boolean isOrderDetailsVisible() {
        try {
            return orderDetails.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }
}
