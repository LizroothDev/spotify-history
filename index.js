const { app, browserWindow, BrowserWindow} = require('electron');

const createWindow = () => {
    const win = new BrowserWindow ({
        width: 800,
        height: 600
    });

    //win.loadFile('index.html');
    win.loadURL('http://localhost:81/spotify-history/index.php');

};

app.whenReady().then(() => {
    createWindow()
})