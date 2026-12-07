function insecure() {
    // Dangerous: eval
    eval("console.log('bad')");
}

function hardcodedPassword2() {
    let password = "SuperSecret123";
    return password;
}