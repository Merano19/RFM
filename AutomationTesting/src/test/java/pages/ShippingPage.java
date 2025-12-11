package pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.Select;

/**
 * Page Object Model for Shipping Page
 */
public class ShippingPage extends BasePage {

    // Web Elements
    @FindBy(id = "fullName")
    private WebElement fullNameInput;

    @FindBy(id = "email")
    private WebElement emailInput;

    @FindBy(id = "phone")
    private WebElement phoneInput;

    @FindBy(id = "address")
    private WebElement addressInput;

    @FindBy(id = "city")
    private WebElement cityInput;

    @FindBy(id = "province")
    private WebElement provinceSelect;

    @FindBy(id = "zipCode")
    private WebElement zipCodeInput;

    @FindBy(xpath = "//button[contains(text(), 'Continue to Payment') or contains(@onclick, 'continueToPayment')]")
    private WebElement continueToPaymentButton;

    @FindBy(xpath = "//h2[contains(text(), 'Shipping Address') or contains(text(), 'SHIPPING')]")
    private WebElement shippingHeader;

    @FindBy(xpath = "//div[contains(@class, 'step') and contains(@class, 'active')]//span[contains(text(), 'Place Order')]")
    private WebElement activeStep;

    // Constructor
    public ShippingPage(WebDriver driver) {
        super(driver);
    }

    // Actions
    public boolean isShippingPageLoaded() {
        try {
            wait.until(ExpectedConditions.visibilityOf(shippingHeader));
            return shippingHeader.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public void enterFullName(String fullName) {
        wait.until(ExpectedConditions.visibilityOf(fullNameInput));
        fullNameInput.clear();
        fullNameInput.sendKeys(fullName);
    }

    public void enterEmail(String email) {
        emailInput.clear();
        emailInput.sendKeys(email);
    }

    public void enterPhone(String phone) {
        phoneInput.clear();
        phoneInput.sendKeys(phone);
    }

    public void enterAddress(String address) {
        addressInput.clear();
        addressInput.sendKeys(address);
    }

    public void enterCity(String city) {
        cityInput.clear();
        cityInput.sendKeys(city);
    }

    public void selectProvince(String province) {
        Select select = new Select(provinceSelect);
        select.selectByVisibleText(province);
    }

    public void enterZipCode(String zipCode) {
        zipCodeInput.clear();
        zipCodeInput.sendKeys(zipCode);
    }

    public PaymentPage fillShippingFormAndContinue(String fullName, String email, String phone, 
                                                     String address, String city, String province, String zipCode) {
        enterFullName(fullName);
        enterEmail(email);
        enterPhone(phone);
        enterAddress(address);
        enterCity(city);
        selectProvince(province);
        enterZipCode(zipCode);
        return continueToPayment();
    }

    public PaymentPage continueToPayment() {
        wait.until(ExpectedConditions.elementToBeClickable(continueToPaymentButton));
        continueToPaymentButton.click();
        return new PaymentPage(driver);
    }

    public boolean isContinueButtonEnabled() {
        return continueToPaymentButton.isEnabled();
    }
}
