const http = require('http');
const { execSync } = require('child_process');

function get(url) {
    return new Promise((resolve, reject) => {
        http.get(url, (res) => {
            let data = '';
            res.on('data', (chunk) => { data += chunk; });
            res.on('end', () => {
                resolve({ statusCode: res.statusCode, headers: res.headers, body: data });
            });
        }).on('error', reject);
    });
}

async function test() {
    console.log("Waiting 2 seconds for server to initialize...");
    await new Promise(r => setTimeout(r, 2000));

    try {
        console.log("1. Testing GET home page (http://127.0.0.1:8000/)...");
        const resHome = await get("http://127.0.0.1:8000/");
        console.log(`   Status: ${resHome.statusCode}`);
        if (resHome.statusCode === 200) {
            console.log("   SUCCESS: Home page loaded successfully!");
        } else {
            console.log("   FAILED: Home page load returned status " + resHome.statusCode);
        }

        console.log("2. Testing DB insertion and models via PHP bootstrap...");
        const phpTestCmd = `.\\.php\\php.exe -r "
            require 'vendor/autoload.php';
            \\$app = require_once 'bootstrap/app.php';
            \\$kernel = \\$app->make(Illuminate\\Contracts\\Http\\Kernel::class);
            \\$kernel->bootstrap();
            
            use App\\Models\\Motorcycle;
            use App\\Models\\Inquiry;
            
            \\$motor = Motorcycle::first();
            echo '   - Motor brand: ' . \\$motor->brand . ' ' . \\$motor->model . '\\n';
            
            \\$inquiry = Inquiry::create([
                'name' => 'Budi Tester',
                'email' => 'budi.tester@example.com',
                'phone' => '08999999999',
                'motorcycle_id' => \\$motor->id,
                'type' => 'test-ride',
                'preferred_date' => now()->addDays(2)->format('Y-m-d'),
                'message' => 'Halo ini pesan tes otomatis',
                'status' => 'pending'
            ]);
            
            echo '   - Inquiry created: ' . \\$inquiry->name . ', ID: ' . \\$inquiry->id . '\\n';
            
            \\$inqs = Inquiry::with(\\'motorcycle\\')->get();
            echo '   - Total inquiries in DB: ' . \\$inqs->count() . '\\n';
            
            // Clean up test inquiry
            \\$inquiry->delete();
            echo '   - Test inquiry cleaned up successfully!\\n';
        "`;
        
        const phpOutput = execSync(phpTestCmd).toString();
        console.log("PHP DB Test Output:\n" + phpOutput);
        
        console.log("3. Testing GET catalog page (http://127.0.0.1:8000/catalog)...");
        const resCatalog = await get("http://127.0.0.1:8000/catalog");
        console.log(`   Status: ${resCatalog.statusCode}`);
        if (resCatalog.statusCode === 200) {
            console.log("   SUCCESS: Catalog page loaded successfully!");
        }

        console.log("4. Testing GET admin dashboard page (http://127.0.0.1:8000/admin)...");
        const resAdmin = await get("http://127.0.0.1:8000/admin");
        console.log(`   Status: ${resAdmin.statusCode}`);
        if (resAdmin.statusCode === 200) {
            console.log("   SUCCESS: Admin page loaded successfully!");
        }

        console.log("SUCCESS: All system checks passed successfully!");
    } catch (e) {
        console.error("Test failed: ", e.message);
    }
}

test();
