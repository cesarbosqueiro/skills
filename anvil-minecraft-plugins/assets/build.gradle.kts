import net.ltgt.gradle.errorprone.errorprone
import net.ltgt.gradle.nullaway.nullaway

plugins {
    java
    checkstyle
    pmd
    alias(libs.plugins.shadow)
    alias(libs.plugins.run.paper)
    alias(libs.plugins.errorprone)
    alias(libs.plugins.nullaway)
    alias(libs.plugins.spotless)
}

group = "com.craftwar"
version = "1.0.0"

val relocationRoot = "com.craftwar.${project.name}.libs"

repositories {
    mavenCentral()
    maven("https://repo.papermc.io/repository/maven-public/") { name = "papermc" }
}

java {
    toolchain.languageVersion.set(JavaLanguageVersion.of(25))
}

dependencies {
    compileOnly(libs.paper.api)
    compileOnly(libs.jspecify)
    implementation(libs.lettuce)
    implementation(libs.hikari)
    implementation(libs.mariadb)
    errorprone(libs.errorprone.core)
    errorprone(libs.nullaway)

    testImplementation(platform(libs.junit.bom))
    testImplementation(libs.junit.jupiter)
    testImplementation(libs.paper.api.latest)
    testImplementation(libs.mockbukkit)
    testImplementation(libs.testcontainers.junit)
    testImplementation(libs.testcontainers.mariadb)
    testRuntimeOnly(libs.junit.launcher)
}

nullaway {
    onlyNullMarked = true
}

tasks.withType<JavaCompile>().configureEach {
    options.release.set(25)
    options.encoding = "UTF-8"
    options.compilerArgs.addAll(listOf("-Xlint:all", "-Werror"))
    options.errorprone {
        disableWarningsInGeneratedCode.set(true)
        error("DefaultCharset")
        nullaway {
            error()
            jspecifyMode.set(true)
        }
    }
}

checkstyle {
    toolVersion = libs.versions.checkstyle.get()
    configFile = rootProject.file("config/checkstyle/checkstyle.xml")
    maxWarnings = 0
}

pmd {
    toolVersion = libs.versions.pmd.get()
    isConsoleOutput = true
    ruleSetFiles = files()
    ruleSets = listOf(
        "category/java/bestpractices.xml",
        "category/java/errorprone.xml",
        "category/java/multithreading.xml",
    )
}

spotless {
    java {
        palantirJavaFormat()
        removeUnusedImports()
        trimTrailingWhitespace()
        endWithNewline()
    }
}

tasks.withType<Test>().configureEach {
    jvmArgs("-Dfile.encoding=UTF-8", "-Dstdout.encoding=UTF-8", "-Dstderr.encoding=UTF-8")
}

tasks.test {
    useJUnitPlatform { excludeTags("integration") }
}

val legacyCharsetTest by tasks.registering(Test::class) {
    description = "Runs unit tests with a legacy default charset to prove explicit UTF-8 handling."
    group = "verification"
    testClassesDirs = sourceSets.test.get().output.classesDirs
    classpath = sourceSets.test.get().runtimeClasspath
    useJUnitPlatform { excludeTags("integration") }
    jvmArgumentProviders.add(CommandLineArgumentProvider { listOf("-Dfile.encoding=ISO-8859-1") })
}

val integrationTest by tasks.registering(Test::class) {
    description = "Runs MySQL and Redis contract tests against containers."
    group = "verification"
    testClassesDirs = sourceSets.test.get().output.classesDirs
    classpath = sourceSets.test.get().runtimeClasspath
    useJUnitPlatform { includeTags("integration") }
    shouldRunAfter(tasks.test)
}

tasks.shadowJar {
    archiveClassifier.set("")
    relocate("io.lettuce", "$relocationRoot.lettuce")
    relocate("io.netty", "$relocationRoot.netty")
    relocate("reactor", "$relocationRoot.reactor")
    relocate("com.zaxxer.hikari", "$relocationRoot.hikari")
    relocate("org.mariadb", "$relocationRoot.mariadb")
    mergeServiceFiles()
}

tasks.build {
    dependsOn(tasks.shadowJar)
}

tasks.processResources {
    filteringCharset = "UTF-8"
    val manifestProperties = mapOf("version" to project.version)
    inputs.properties(manifestProperties)
    filesMatching("plugin.yml") { expand(manifestProperties) }
}

tasks.runServer {
    minecraftVersion(libs.versions.paper.run.get())
}
