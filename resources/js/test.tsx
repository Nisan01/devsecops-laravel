function insecure() {
    // Dangerous: eval
    eval("console.log('bad')");
}

function hardcodedPassword() {
    let password = "SuperSecret123";
    return password;
}