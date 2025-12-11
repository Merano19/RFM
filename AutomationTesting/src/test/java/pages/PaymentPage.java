package pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.ui.ExpectedConditions;

import java.util.List;

/**
 * Page Object Model for Payment Page
 */
public class PaymentPage extends BasePage {

    // Web Elements
    @FindBy(xpath = "//h2[contains(text(), 'Payment') or contains(text(), 'PAYMENT')]")
    private WebElement paymentHeader;

    @FindBy(xpath = "//div[contains(@class, 'payment-method') or contains(@class, 'payment-option')]")
    private List<WebElement> paymentMethods;

    @FindBy(xpath = "//button[contains(text(), 'PayPal') or @data-payment='paypal']")
    private WebElement paypalButton;

    @FindBy(xpath = "//button[contains(text(), 'Credit Card') or @data-payment='card']")
    private WebElement creditCardButton;

    @FindBy(xpath = "//button[contains(text(), 'GCash') or @data-payment='gcash']")
    private WebElement gcashButton;

    @FindBy(xpath = "//button[contains(text(), 'Cash') or @data-payment='cash']")
    private WebElement cashButton;

    @FindBy(xpath = "//button[contains(text(), 'Place Order') or contains(text(), 'Complete Order') or contains(@onclick, 'completeOrder')]")
    private WebElement placeOrderButton;

    @FindBy(xpath = "//div[contains(@class, 'order-summary')]")
    private WebElement orderSummary;

    @FindBy(xpath = "//div[contains(@class, 'total') or contains(text(), 'Total')]")
    private WebElement totalAmount;

    // Constructor
    public PaymentPage(WebDriver driver) {
        super(driver);
    }

    // Actions
    public boolean isPaymentPageLoaded() {
        try {
            wait.until(ExpectedConditions.visibilityOf(paymentHeader));
            return paymentHeader.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public void selectPayPal() {
        wait.until(ExpectedConditions.elementToBeClickable(paypalButton));
        paypalButton.click();
    }

    public void selectCreditCard() {
        wait.until(ExpectedConditions.elementToBeClickable(creditCardButton));
        creditCardButton.click();
    }

    public void selectGCash() {
        wait.until(ExpectedConditions.elementToBeClickable(gcashButton));
        gcashButton.click();
    }

    public void selectCash() {
        wait.until(ExpectedConditions.elementToBeClickable(cashButton));
        cashButton.click();
    }

    public OrderCompletePage placeOrder() {
        wait.until(ExpectedConditions.elementToBeClickable(placeOrderButton));
        placeOrderButton.click();
        return new OrderCompletePage(driver);
    }

    public OrderCompletePage completeOrderWithPayment(String paymentMethod) {
        switch (paymentMethod.toLowerCase()) {
            case "paypal":
                selectPayPal();
                break;
            case "card":
            case "credit card":
                selectCreditCard();
                break;
            case "gcash":
                selectGCash();
                break;
            case "cash":
                selectCash();
                break;
            default:
                throw new IllegalArgumentException("Invalid payment method: " + paymentMethod);
        }
        
        try {
            Thread.sleep(1000); // Wait for selection to register
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
        
        return placeOrder();
    }

    public int getPaymentMethodCount() {
        return paymentMethods.size();
    }

    public String getTotalAmount() {
        return totalAmount.getText();
    }

    public boolean isOrderSummaryVisible() {
        try {
            return orderSummary.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }
}
