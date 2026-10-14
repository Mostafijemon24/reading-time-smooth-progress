/**
 * Decorative clock icon used by the reading-time preview.
 */

export function ClockIcon() {
	return (
		<svg
			className="rtsp-reading-time__icon"
			width="1em"
			height="1em"
			viewBox="0 0 24 24"
			fill="none"
			aria-hidden="true"
			focusable="false"
		>
			<circle
				cx="12"
				cy="12"
				r="9"
				stroke="currentColor"
				strokeWidth="2"
			/>
			<path
				d="M12 7v5l3 2"
				stroke="currentColor"
				strokeWidth="2"
				strokeLinecap="round"
				strokeLinejoin="round"
			/>
		</svg>
	);
}
