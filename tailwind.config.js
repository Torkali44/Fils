import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        fils: {
          green:   '#0E3A2A',
          green2:  '#154C38',
          gold:    '#C9A44C',
          gold2:   '#E5C87A',
          cream:   '#F7F5EE',
          ink:     '#0B1F17',
        },
      },
      fontFamily: {
        sans:    ['Cairo', ...defaultTheme.fontFamily.sans],
        display: ['"Playfair Display"', 'serif'],
      },
      boxShadow: {
        'gold': '0 6px 20px -6px rgba(201,164,76,0.35)',
      },
    },
  },
  plugins: [forms, typography],
};
