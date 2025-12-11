# RFM Apparel - Automation Testing

## Overview
This is a Selenium WebDriver automation testing project for the RFM Apparel e-commerce system using Java, TestNG, and Page Object Model (POM) design pattern.

## Project Structure
```
AutomationTesting/
├── src/test/java/
│   ├── pages/              # Page Object Model classes
│   │   ├── BasePage.java
│   │   ├── LoginPage.java
│   │   ├── DashboardPage.java
│   │   ├── CheckoutPage.java
│   │   ├── ShippingPage.java
│   │   ├── PaymentPage.java
│   │   └── OrderCompletePage.java
│   ├── tests/              # Test classes
│   │   ├── BaseTest.java
│   │   ├── LoginTest.java
│   │   ├── CheckoutTest.java
│   │   └── OrderFlowTest.java
│   └── utils/              # Utility classes
│       ├── DriverManager.java
│       └── TestUtils.java
├── src/test/resources/
│   └── config.properties   # Configuration file
├── pom.xml                 # Maven dependencies
└── testng.xml             # TestNG configuration
```

## Technologies Used
- **Java 11+**
- **Selenium WebDriver 4.15.0**
- **TestNG 7.8.0**
- **Maven** - Build automation tool
- **WebDriverManager** - Automatic driver management
- **ExtentReports** - Test reporting

## Page Object Model (POM)
POM is a design pattern that creates an object repository for web elements. Each web page has a corresponding Page Class that contains:
- Web elements (using @FindBy annotations)
- Page actions/methods
- No test logic (only page interactions)

### Benefits of POM:
- Easy maintenance
- Reusable code
- Better readability
- Separation of test logic and page logic

## Prerequisites
1. **Java JDK 11 or higher**
   - Download: https://www.oracle.com/java/technologies/downloads/
   - Verify: `java -version`

2. **Maven**
   - Download: https://maven.apache.org/download.cgi
   - Verify: `mvn -version`

3. **Chrome Browser** (or Firefox/Edge)
   - Latest version recommended

4. **RFM Apparel Application Running**
   - PHP artisan server: `php artisan serve`
   - Default URL: http://localhost:8000

## Setup Instructions

### 1. Install Maven Dependencies
```bash
cd AutomationTesting
mvn clean install
```

### 2. Configure Test Settings
Edit `src/test/resources/config.properties`:
```properties
base.url=http://localhost:8000
browser=chrome
test.email=your-test-email@example.com
test.password=your-test-password
```

### 3. Ensure Test User Exists
Create a test user in your RFM Apparel database with the credentials specified in config.properties.

## Running Tests

### Run All Tests
```bash
mvn test
```

### Run Specific Test Suite
```bash
mvn test -Dtest=LoginTest
mvn test -Dtest=CheckoutTest
mvn test -Dtest=OrderFlowTest
```

### Run with TestNG XML
```bash
mvn clean test -DsuiteXmlFile=testng.xml
```

### Run Tests in Different Browser
Edit config.properties and change:
```properties
browser=firefox   # or edge
```

### Run in Headless Mode
Edit config.properties:
```properties
headless.mode=true
```

## Test Cases Covered

### 1. Login Tests (LoginTest.java)
- ✓ Verify login page loads
- ✓ Successful login with valid credentials
- ✓ Login fails with invalid credentials
- ✓ Login validation with empty fields

### 2. Checkout Tests (CheckoutTest.java)
- ✓ Add product to cart
- ✓ Checkout page loads with items
- ✓ Increase product quantity
- ✓ Decrease product quantity
- ✓ Remove item from cart
- ✓ Proceed to shipping button validation

### 3. Order Flow Tests (OrderFlowTest.java)
- ✓ Complete end-to-end order (cart → checkout → shipping → payment → complete)
- ✓ Order with PayPal payment
- ✓ Order with GCash payment
- ✓ Order with multiple products

## Test Reports

### Screenshots
Failed test screenshots are automatically saved to:
```
test-output/screenshots/
```

### TestNG Reports
After running tests, view HTML reports at:
```
target/surefire-reports/index.html
```

## Troubleshooting

### Issue: WebDriver not found
**Solution:** WebDriverManager automatically downloads drivers, but if issues persist:
```bash
mvn clean install -U
```

### Issue: Element not found
**Solution:** Increase wait times in config.properties:
```properties
implicit.wait=15
explicit.wait=30
```

### Issue: Tests fail on first run
**Solution:** 
- Ensure PHP artisan server is running
- Clear browser cache
- Check if test user credentials are correct

### Issue: Stale element exception
**Solution:** Page might be reloading. Tests already include wait times, but you can increase them in BaseTest.java

## Best Practices Implemented

1. **Page Object Model** - Separation of concerns
2. **Explicit Waits** - Handle dynamic elements
3. **Reusable Methods** - DRY principle
4. **Configuration File** - Easy environment switching
5. **Screenshot on Failure** - Better debugging
6. **TestNG Annotations** - Organized test execution
7. **Maven** - Dependency management

## CI/CD Integration

### GitHub Actions Example
```yaml
name: RFM Automation Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Set up JDK 11
        uses: actions/setup-java@v2
        with:
          java-version: '11'
      - name: Run tests
        run: |
          cd AutomationTesting
          mvn clean test
```

## Presentation Tips

### For Your Adviser:
1. **Show the POM structure** - Explain how each page has its own class
2. **Demo a test run** - Run `mvn test` and show console output
3. **Show test reports** - Open TestNG HTML reports
4. **Explain benefits**:
   - Automated regression testing
   - Faster than manual testing
   - Catches bugs early
   - Consistent test execution

### Demo Flow:
```bash
# 1. Start your Laravel app
cd c:\xampp\htdocs\RFM_Apparel
php artisan serve

# 2. In another terminal, run tests
cd c:\xampp\htdocs\RFM_Apparel\AutomationTesting
mvn clean test

# 3. Show the results
# - Console output with ✓ marks
# - Screenshots folder
# - TestNG reports
```

## Contact & Support
For questions about this automation framework, refer to:
- Selenium Documentation: https://www.selenium.dev/documentation/
- TestNG Documentation: https://testng.org/doc/documentation-main.html
- Maven Documentation: https://maven.apache.org/guides/

---
**Created by:** RFM Apparel Development Team  
**Last Updated:** December 2025
