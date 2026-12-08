import React, { useEffect, useRef } from 'react';
import twemoji from '@twemoji/api';

const Twemoji = ({ children, className = 'w-9 h-9' }) => {
  const rootRef = useRef(null);

  useEffect(() => {
    if (rootRef.current) {
      twemoji.parse(rootRef.current, {
        folder: 'svg',
        ext: '.svg',
        className: `inline-block object-contain ${className}`,
      });
    }
  }, [children, className]);

  return (
    <span ref={rootRef} className="inline-flex items-center justify-center">
      {children}
    </span>
  );
};

export default Twemoji;
