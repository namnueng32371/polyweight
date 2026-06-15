const { SerialPort } = require('serialport');
const { ReadlineParser } = require('@serialport/parser-readline');
const axios = require('axios');

const port = new SerialPort({ path: 'COM3', baudRate: 9600 });
const parser = port.pipe(new ReadlineParser({ delimiter: '\r\n' }));

let stableWeight = "0.0";
let lastChangeTime = Date.now();

port.on('open', () => {
    console.log("✅ Serial port COM3 opened");
});

parser.on('data', async (line) => {
    if (!line.includes("G.W.")) {
        return;
    }

    //console.log("📥 data:", line);

    const match = line.match(/G\.W\.\s*:\s*\+?([\d\.]+)\s*g/);
    if (match) {
        const weight = match[1];

        if (weight !== stableWeight) {
            lastChangeTime = Date.now();
            stableWeight = weight;
        }

        if (weight !== "0.0" && (Date.now() - lastChangeTime) >= 1000 ) {
            console.log("⚖️ Stable Gross Weight:", weight, "g");
            lastChangeTime = Date.now() + 9999

            try {
                const res = await axios.post('http://127.0.0.1:8000/api/weights', { value: weight });
                console.log("✅ Sent stable weight to Laravel:", res.data);
            } catch (err) {
            if (err.response) {
                console.error("❌ Error sending data:", err.response.status, err.response.data);
            } else {
                console.error("Error sending data:", err.message);
            }
            }
        }
    }
});

// รัน terminal ใน Path ...\node-middleware ด้วยคำสั่ง node index.js