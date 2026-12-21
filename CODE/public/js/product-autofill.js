// Fills RAM and storage while the admin types the name ("MacBook Pro M6 16GB 1TB")
// or the specifications ("RAM: 16GB"). A value the admin entered is never replaced.
(() => {
    const field = id => document.getElementById(id);
    const name = field('name');
    const specifications = field('specifications');

    const sizesIn = text => [...text.matchAll(/(\d+)\s*(TB|GB)\b/gi)]
        .map(([, number, unit]) => number * (unit.toUpperCase() === 'TB' ? 1024 : 1));

    // First size on a "Label: value" line whose label matches.
    const sizeOfLine = label => specifications.value.split('\n')
        .filter(line => line.includes(':') && label.test(line.split(':')[0]))
        .flatMap(sizesIn)[0];

    // In a name the largest size is the storage and the first other one the RAM.
    // A single size is storage from 64 GB up ("iPhone 16 128GB"), RAM below that.
    const sizesOfName = () => {
        const sizes = sizesIn(name.value);
        const largest = Math.max(...sizes);
        if (sizes.length === 1) return largest >= 64 ? { storage: largest } : { ram: largest };
        return { ram: sizes.find(size => size < largest), storage: sizes.length ? largest : undefined };
    };

    const fill = (input, text) => {
        if (input.value === '' || input.value === input.dataset.filled) {
            input.value = input.dataset.filled = text;
        }
    };

    const update = () => {
        const fromName = sizesOfName();
        const ram = sizeOfLine(/\bram\b/i) ?? fromName.ram;
        const storage = sizeOfLine(/ổ cứng|ssd|hdd|lưu trữ|bộ nhớ(?! *(ram|đệm|đồ h))/i) ?? fromName.storage;

        if (ram) fill(field('ram_gb'), String(ram));
        if (storage) fill(field('storage_gb'), storage % 1024 ? `${storage} GB` : `${storage / 1024} TB`);
    };

    name.addEventListener('input', update);
    specifications.addEventListener('input', update);
})();
