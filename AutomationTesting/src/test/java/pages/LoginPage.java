package pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.ui.ExpectedConditions;

/**
 * Page Object Model for Login Page
 */
public class LoginPage extends BasePage {

    // Web Elements
    @FindBy(id = "email")
    private WebElement emailInput;

    @FindBy(id = "password")
    private WebElement passwordInput;

    @FindBy(xpath = "//button[contains(text(), 'Log in') or @type='submit']")
    private WebElement loginButton;

    @FindBy(xpath = "//a[contains(text(), 'Forgot your password?')]")
    private WebElement forgotPasswordLink;

    @FindBy(xpath = "//a[contains(text(), 'Register')]")
    private WebElement registerLink;

    @FindBy(xpath = "//div[contains(@class, 'error') or contains(@class, 'alert')]")
    private WebElement errorMessage;

    // Constructor
    public LoginPage(WebDriver driver) {
        super(driver);
    }

    // Actions
    public void enterEmail(String email) {
        wait.until(ExpectedConditions.visibilityOf(emailInput));
        emailInput.clear();
        emailInput.sendKeys(email);
    }

    public void enterPassword(String password) {
        wait.until(ExpectedConditions.visibilityOf(passwordInput));
        passwordInput.clear();
        passwordInput.sendKeys(password);
    }

    public void clickLoginButton() {
        wait.until(ExpectedConditions.elementToBeClickable(loginButton));
        loginButton.click();
    }

    public DashboardPage login(String email, String password) {
        enterEmail(email);
        enterPassword(password);
        clickLoginButton();
        return new DashboardPage(driver);
    }

    public void clickForgotPassword() {
        forgotPasswordLink.click();
    }

    public void clickRegister() {
        registerLink.click();
    }

    public boolean isErrorMessageDisplayed() {
        try {
            return errorMessage.isDisplayed();
        } catch (Exception e) {
            return false;
        }
    }

    public String getErrorMessage() {
        if (isErrorMessageDisplayed()) {
            return errorMessage.getText();
        }
        return "";
    }
}
