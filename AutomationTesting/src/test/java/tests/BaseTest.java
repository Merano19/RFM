package tests;

import org.openqa.selenium.WebDriver;
import org.testng.ITestResult;
import org.testng.annotations.AfterMethod;
import org.testng.annotations.AfterSuite;
import org.testng.annotations.BeforeMethod;
import org.testng.annotations.BeforeSuite;
import utils.DriverManager;
import utils.TestUtils;

/**
 * Base Test class that all test classes will extend
 * Handles WebDriver setup and teardown
 */
public class BaseTest {
    protected WebDriver driver;
    protected String baseUrl;

    @BeforeSuite
    public void setupSuite() {
        System.out.println("=== Starting RFM Apparel Test Suite ===");
        baseUrl = DriverManager.getProperty("base.url");
    }

    @BeforeMethod
    public void setup() {
        driver = DriverManager.getDriver();
        driver.get(baseUrl);
        System.out.println("Navigating to: " + baseUrl);
    }

    @AfterMethod
    public void teardown(ITestResult result) {
        // Take screenshot on failure
        if (result.getStatus() == ITestResult.FAILURE) {
            System.out.println("Test Failed: " + result.getName());
            String screenshotPath = TestUtils.takeScreenshot(driver, result.getName());
            System.out.println("Screenshot saved at: " + screenshotPath);
        } else if (result.getStatus() == ITestResult.SUCCESS) {
            System.out.println("Test Passed: " + result.getName());
        }
        
        DriverManager.quitDriver();
    }

    @AfterSuite
    public void teardownSuite() {
        System.out.println("=== Test Suite Completed ===");
    }
}
