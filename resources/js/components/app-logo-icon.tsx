import { SVGAttributes } from 'react';

/**
 * DepaMatch mark: a house with a door. Takes the color from fill-current.
 */
export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg {...props} viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path fillRule="evenodd" clipRule="evenodd" d="M16 3 3 13.2V29h26V13.2L16 3Zm-3.5 26v-8.5a3.5 3.5 0 1 1 7 0V29h-7Z" />
        </svg>
    );
}
