<div class="dc:w-full dc:flex dc:flex-col">
    <label class="dc:mb-2" for="<?= $commune_for ?>_comuna">Selecciona la Comuna*</label>
    <select
        id="<?= $commune_for ?>_comuna"
        name="<?= $commune_for ?>_comuna"
        class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg"
        required>
        <option value="" disabled selected>Selecciona la Comuna</option>
        <?php foreach ($communes as $comuna): ?>
            <option value="<?= esc_attr($comuna['id']); ?>"><?= esc_html($comuna['name']); ?></option>
        <?php endforeach; ?>
    </select>
</div>