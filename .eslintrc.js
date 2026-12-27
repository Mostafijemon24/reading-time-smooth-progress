module.exports = {
	root: true,
	extends: [ 'plugin:@wordpress/eslint-plugin/recommended' ],
	overrides: [
		{
			// Shipped to browsers without a build step, so it stays ES5.
			files: [ 'assets/**/*.js' ],
			env: { browser: true },
			globals: { ResizeObserver: 'readonly' },
			rules: {
				'no-var': 'off',
				'object-shorthand': 'off',
			},
		},
	],
};
