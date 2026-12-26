<template>
  <DefaultField
    :field="field"
    :errors="errors"
    :show-help-text="showHelpText"
    :full-width-content="fullWidthContent"
  >
    <template #field>
      <input
        :id="field.attribute"
        v-model="value"
        type="text"
        class="w-full form-control form-input form-control-bordered form-input-bordered"
        :class="errorClasses"
        placeholder="user/track_title"
        :disabled="isReadonly"
        @change="preview"
      />

      <iframe
        v-if="src"
        class="soundcloud-player mt-2"
        :src="src"
        :title="field.name"
        scrolling="no"
        allow="autoplay"
      ></iframe>
    </template>
  </DefaultField>
</template>

<script>
import { FormField, HandlesValidationErrors } from 'laravel-nova'
import playerUrl from '../playerUrl'

export default {
  mixins: [FormField, HandlesValidationErrors],

  props: ['resourceName', 'resourceId', 'field'],

  data() {
    return {
      src: null,
    }
  },

  methods: {
    /**
     * Refresh the player when the input changes (not on every keystroke) and start playing.
     */
    preview() {
      this.src = playerUrl(this.value, true)
    },

    /*
     * Set the initial, internal value for the field.
     */
    setInitialValue() {
      this.value = this.field.value || ''
      this.src = playerUrl(this.value, false)
    },

    /**
     * Fill the given FormData object with the field's internal value.
     */
    fill(formData) {
      this.fillIfVisible(formData, this.fieldAttribute, this.value || '')
    },
  },
}
</script>
