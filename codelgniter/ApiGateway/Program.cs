using Ocelot.DependencyInjection;
using Ocelot.Middleware;

var builder = WebApplication.CreateBuilder(args);

// 1. Load konfigurasi ocelot.json
builder.Configuration.AddJsonFile("ocelot.json", optional: false, reloadOnChange: true);

// 2. Tambahkan Service Ocelot
builder.Services.AddOcelot(builder.Configuration);

// 3. Tambahkan CORS (Agar PHP bisa akses Gateway)
builder.Services.AddCors(options =>
{
    options.AddPolicy("AllowPHP",
        policy =>
        {
            policy.AllowAnyOrigin()
                  .AllowAnyMethod()
                  .AllowAnyHeader();
        });
});

var app = builder.Build();

app.UseCors("AllowPHP");

// 4. Aktifkan Ocelot
await app.UseOcelot();

// 5. Jalan di Port 9000 (Port Satpam)
app.Run("http://localhost:9000");