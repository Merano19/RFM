package tests;

import org.testng.Assert;
import org.testng.annotations.Test;
import pages.DashboardPage;
import pages.LoginPage;
import utils.DriverManager;

/**
 * Test cases for Login functionality
 */
public class LoginTest extends BaseTest {

    @Test(priority = 1, description = "Verify login page loads successfully")
    public void testLoginPageLoad() {
        driver.get(baseUrl + "/login");
        LoginPage loginPage = new LoginPage(driver);
        
        Assert.assertTrue(loginPage.getPageTitle().contains("Login") || 
                         loginPage.getPageTitle().contains("RFM"), 
                         "Login page title should contain 'Login' or 'RFM'");
        System.out.println("✓ Login page loaded successfully");
    }

    @Test(priority = 2, description = "Verify successful login with valid credentials")
    public void testValidLogin() {
        driver.get(baseUrl + "/login");
        LoginPage loginPage = new LoginPage(driver);
        
        String email = DriverManager.getProperty("test.email");
        String password = DriverManager.getProperty("test.password");
        
        DashboardPage dashboardPage = loginPage.login(email, password);
        
        // Wait for dashboard to load
        try {
            Thread.sleep(2000);
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
        
        Assert.assertTrue(dashboardPage.isDashboardLoaded(), 
                         "Dashboard should be loaded after successful login");
        System.out.println("✓ User logged in successfully");
    }

    @Test(priority = 3, description = "Verify login fails with invalid credentials")
    public void testInvalidLogin() {
        driver.get(baseUrl + "/login");
        LoginPage loginPage = new LoginPage(driver);
        
        loginPage.login("invalid@email.com", "wrongpassword");
        
        // Wait for error message
        try {
            Thread.sleep(2000);
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
        
        // Should either show error message or stay on login page
        boolean hasError = loginPage.isErrorMessageDisplayed() || 
                          loginPage.getCurrentUrl().contains("login");
        
        Assert.assertTrue(hasError, "Login should fail with invalid credentials");
        System.out.println("✓ Invalid login handled correctly");
    }

    @Test(priority = 4, description = "Verify login with empty credentials")
    public void testEmptyCredentialsLogin() {
        driver.get(baseUrl + "/login");
        LoginPage loginPage = new LoginPage(driver);
        
        loginPage.enterEmail("");
        loginPage.enterPassword("");
        loginPage.clickLoginButton();
        
        // Wait for validation
        try {
            Thread.sleep(1000);
        } catch (InterruptedException e) {
            e.printStackTrace();
        }
        
        // Should stay on login page
        Assert.assertTrue(loginPage.getCurrentUrl().contains("login"), 
                         "Should remain on login page with empty credentials");
        System.out.println("✓ Empty credentials validation working");
    }
}
