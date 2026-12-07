/**
 * Huurbaken v3.1 Frontend Interactions
 * - Mobile navigation drawer
 * - FAQ accordion toggle
 * - Property Image Gallery Lightbox Popup Slider (Prev + Next + Horizontal Track + Thumbnails)
 * - "What We Buy" card -> pre-selects MetForm Property Type radio pill
 * - Default "Apartment Building" pill selection on load
 * - Full Bilingual EN <-> NL (Dutch) Switcher with URL (?lang=nl) & localStorage persistence
 */

(function () {
	'use strict';

	// 1. Mobile Navigation Drawer
	const menuToggle = document.getElementById('hb-menu-toggle');
	const mobileDrawer = document.getElementById('hb-mobile-drawer');
	if (menuToggle && mobileDrawer) {
		menuToggle.addEventListener('click', () => {
			const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', String(!expanded));
			mobileDrawer.hidden = expanded;
		});
		mobileDrawer.querySelectorAll('a').forEach((link) => {
			link.addEventListener('click', () => {
				menuToggle.setAttribute('aria-expanded', 'false');
				mobileDrawer.hidden = true;
			});
		});
	}

	// 2. FAQ Accordion
	document.querySelectorAll('[data-hb-faq]').forEach((list) => {
		const items = list.querySelectorAll('.hb-faq-item');
		items.forEach((item) => {
			const trigger = item.querySelector('.hb-faq-trigger');
			const panel = item.querySelector('.hb-faq-panel');
			const icon = item.querySelector('.hb-faq-icon');
			if (!trigger || !panel) return;

			trigger.addEventListener('click', () => {
				const isOpen = trigger.getAttribute('aria-expanded') === 'true';

				items.forEach((other) => {
					const oTrigger = other.querySelector('.hb-faq-trigger');
					const oPanel = other.querySelector('.hb-faq-panel');
					const oIcon = other.querySelector('.hb-faq-icon');
					if (oTrigger && oPanel) {
						oTrigger.setAttribute('aria-expanded', 'false');
						oPanel.hidden = true;
						other.classList.remove('is-open');
						if (oIcon) oIcon.textContent = '+';
					}
				});

				if (!isOpen) {
					trigger.setAttribute('aria-expanded', 'true');
					panel.hidden = false;
					item.classList.add('is-open');
					if (icon) icon.textContent = '\u2212';
				}
			});
		});
	});

	// 3. Property Image Gallery Lightbox Popup Slider (Prev + Next + Horizontal Track + Thumbnails)
	(function initGalleryLightbox() {
		const galleries = document.querySelectorAll('[data-hb-gallery]');
		if (!galleries.length) return;

		let modal = null;
		let trackEl = null;
		let thumbsEl = null;
		let counterEl = null;
		let activeItems = [];
		let activeIndex = 0;
		let touchStartX = 0;

		function ensureModal() {
			if (modal) return;
			modal = document.createElement('div');
			modal.className = 'hb-lightbox';
			modal.setAttribute('role', 'dialog');
			modal.setAttribute('aria-modal', 'true');
			modal.setAttribute('aria-label', 'Property gallery slider');
			modal.innerHTML =
				'<div class="hb-lb-topbar">' +
					'<span class="hb-lightbox-counter" data-hb-lb-counter></span>' +
					'<button type="button" class="hb-lightbox-close" data-hb-lb-close aria-label="Close gallery">' +
						'<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
					'</button>' +
				'</div>' +
				'<div class="hb-lb-main" data-hb-lb-main>' +
					'<button type="button" class="hb-lightbox-nav hb-lightbox-prev" data-hb-lb-prev aria-label="Previous slide">' +
						'<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>' +
					'</button>' +
					'<div class="hb-lb-viewport" data-hb-lb-viewport>' +
						'<div class="hb-lb-track" data-hb-lb-track></div>' +
					'</div>' +
					'<button type="button" class="hb-lightbox-nav hb-lightbox-next" data-hb-lb-next aria-label="Next slide">' +
						'<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>' +
					'</button>' +
				'</div>' +
				'<div class="hb-lb-thumbs" data-hb-lb-thumbs role="tablist" aria-label="Gallery thumbnails"></div>';
			document.body.appendChild(modal);

			trackEl = modal.querySelector('[data-hb-lb-track]');
			thumbsEl = modal.querySelector('[data-hb-lb-thumbs]');
			counterEl = modal.querySelector('[data-hb-lb-counter]');

			modal.querySelector('[data-hb-lb-close]').addEventListener('click', closeLightbox);
			modal.querySelector('[data-hb-lb-prev]').addEventListener('click', (e) => {
				e.stopPropagation();
				stepLightbox(-1);
			});
			modal.querySelector('[data-hb-lb-next]').addEventListener('click', (e) => {
				e.stopPropagation();
				stepLightbox(1);
			});

			modal.addEventListener('click', (e) => {
				if (
					e.target === modal ||
					e.target.classList.contains('hb-lb-main') ||
					e.target.classList.contains('hb-lb-viewport') ||
					e.target.classList.contains('hb-lb-slide')
				) {
					closeLightbox();
				}
			});

			modal.addEventListener('touchstart', (e) => {
				if (e.changedTouches && e.changedTouches.length) {
					touchStartX = e.changedTouches[0].clientX;
				}
			}, { passive: true });

			modal.addEventListener('touchend', (e) => {
				if (!e.changedTouches || !e.changedTouches.length) return;
				const dx = e.changedTouches[0].clientX - touchStartX;
				if (Math.abs(dx) > 42) {
					stepLightbox(dx < 0 ? 1 : -1);
				}
			}, { passive: true });

			document.addEventListener('keydown', (e) => {
				if (!modal || !modal.classList.contains('is-open')) return;
				if (e.key === 'Escape') closeLightbox();
				if (e.key === 'ArrowLeft') stepLightbox(-1);
				if (e.key === 'ArrowRight') stepLightbox(1);
			});
		}

		function buildSlides(items) {
			trackEl.innerHTML = '';
			thumbsEl.innerHTML = '';

			items.forEach((item, idx) => {
				const slide = document.createElement('div');
				slide.className = 'hb-lb-slide';
				const mat = document.createElement('figure');
				mat.className = 'hb-lb-photo-mat';
				mat.style.margin = '0';
				const img = document.createElement('img');
				img.className = 'hb-lightbox-img';
				img.src = item.href;
				img.alt = item.alt || ('Gallery image ' + (idx + 1));
				mat.appendChild(img);
				slide.appendChild(mat);
				trackEl.appendChild(slide);

				const thumbBtn = document.createElement('button');
				thumbBtn.type = 'button';
				thumbBtn.className = 'hb-lb-thumb';
				thumbBtn.setAttribute('aria-label', 'Go to image ' + (idx + 1));
				const tImg = document.createElement('img');
				tImg.src = item.thumb || item.href;
				tImg.alt = '';
				thumbBtn.appendChild(tImg);
				thumbBtn.addEventListener('click', (e) => {
					e.stopPropagation();
					goToSlide(idx, true);
				});
				thumbsEl.appendChild(thumbBtn);
			});
		}

		function goToSlide(index, animate) {
			if (!activeItems.length || !trackEl) return;
			activeIndex = (index + activeItems.length) % activeItems.length;
			trackEl.style.transition = animate === false ? 'none' : 'transform 0.44s cubic-bezier(0.22, 1, 0.36, 1)';
			trackEl.style.transform = 'translate3d(-' + (activeIndex * 100) + '%, 0, 0)';
			if (animate === false) {
				void trackEl.offsetWidth;
				trackEl.style.transition = '';
			}
			if (counterEl) {
				counterEl.textContent = (activeIndex + 1) + ' / ' + activeItems.length;
			}
			if (thumbsEl) {
				Array.from(thumbsEl.children).forEach((btn, i) => {
					btn.classList.toggle('is-active', i === activeIndex);
				});
			}
		}

		function openLightbox(items, index) {
			ensureModal();
			activeItems = items;
			buildSlides(items);
			goToSlide(index, false);
			modal.classList.add('is-open');
			document.body.classList.add('hb-lightbox-lock');
		}

		function closeLightbox() {
			if (!modal) return;
			modal.classList.remove('is-open');
			document.body.classList.remove('hb-lightbox-lock');
		}

		function stepLightbox(delta) {
			goToSlide(activeIndex + delta, true);
		}

		galleries.forEach((gallery) => {
			const links = Array.from(gallery.querySelectorAll('[data-hb-lightbox-item]'));
			const items = links.map((link) => {
				const thumb = link.querySelector('img');
				return {
					href: link.getAttribute('href') || (thumb ? thumb.src : ''),
					thumb: thumb ? thumb.src : (link.getAttribute('href') || ''),
					alt: thumb ? (thumb.getAttribute('alt') || '') : ''
				};
			});

			links.forEach((link, idx) => {
				link.addEventListener('click', (e) => {
					e.preventDefault();
					e.stopPropagation();
					openLightbox(items, idx);
				});
			});
		});
	})();

	// 4. "What We Buy" card click -> select matching Property Type in MetForm
	document.querySelectorAll('[data-hb-select-type]').forEach((link) => {
		link.addEventListener('click', () => {
			const val = link.getAttribute('data-hb-select-type');
			if (!val) return;
			window.setTimeout(() => {
				const radios = document.querySelectorAll('input[type="radio"][name="hb_property_type"]');
				radios.forEach((radio) => {
					if ((radio.value || '').toLowerCase() === val.toLowerCase()) {
						radio.click();
					}
				});
			}, 350);
		});
	});

	// 5. Pre-select "Apartment Building" pill cleanly on load if none checked yet
	window.setTimeout(() => {
		const radios = document.querySelectorAll('input[type="radio"][name="hb_property_type"]');
		if (!radios.length) return;
		const hasChecked = Array.from(radios).some((r) => r.checked);
		if (!hasChecked) {
			radios.forEach((radio) => {
				if ((radio.value || '').toLowerCase() === 'apartment building') {
					radio.click();
				}
			});
		}
	}, 500);

	// 6. Bilingual EN <-> NL (Dutch) Switcher
	const NL_DICT = {
		'DIRECT PROPERTY ACQUISITIONS': 'DIRECTE VASTGOEDAANKOOP',
		'DIRECT PROPERTY BUYER - GERMANY': 'DIRECTE VASTGOEDAANKOOP',
		'DIRECT PROPERTY BUYER \u00b7 GERMANY': 'DIRECTE VASTGOEDAANKOOP',
		'What We Buy': 'Wat wij kopen',
		'How It Works': 'Hoe het werkt',
		'Why Us': 'Waarom wij',
		'Our Properties': 'Ons aanbod',
		'Properties': 'Panden',
		'FAQ': 'Veelgestelde vragen',
		'Sell Your Property': 'Verkoop uw woning',
		'Sell Your Property \u2192': 'Verkoop uw woning \u2192',

		'DIRECT BUYER IN GERMANY \u00b7 NOT A REAL ESTATE BROKER': 'DIRECTE KOPER IN DUITSLAND \u00b7 GEEN MAKELAAR',
		'Sell Your Rented': 'Verkoop uw verhuurde',
		'Property. Without the': 'woning. Zonder het',
		'Hassle.': 'gedoe.',
		'We buy rented apartments, houses, and residential buildings directly from private owners across Germany. No brokers, no endless viewings, no tenant disruption \u2014 just a calm, clear sale.':
			'Wij kopen verhuurde appartementen, woningen en woongebouwen rechtstreeks van particuliere eigenaren in heel Duitsland. Geen makelaars, geen eindeloze bezichtigingen, geen onrust bij huurders \u2014 gewoon een rustige, duidelijke verkoop.',
		'Direct Buyer': 'Directe koper',
		'We buy directly with our own funds \u2014 no brokers.': 'Wij kopen direct uit eigen middelen \u2014 zonder makelaar.',
		'0% Commission': '0% Courtage',
		'No brokerage fees or hidden costs for sellers.': 'Geen makelaarskosten of verborgen kosten voor verkopers.',
		'Tenants Stay': 'Huurders blijven',
		'Existing leases remain untouched under German law.': 'Bestaande huurcontracten blijven wettelijk volledig intact.',
		'DIRECT ACQUISITION': 'DIRECTE AANKOOP',
		'BERLIN \u00b7 NRW \u00b7 NATIONWIDE': 'BERLIJN \u00b7 NRW \u00b7 HEEL DUITSLAND',
		'\u201cWhen selling a rented home or apartment block, traditional buyers walk away. Because we buy long-term, we don\u2019t.\u201d':
			'\u201cBij de verkoop van een verhuurde woning of appartementencomplex haken gewone kopers af. Omdat wij voor de lange termijn kopen, doen wij dat niet.\u201d',
		'Existing tenants stay protected under German law.': 'Bestaande huurders blijven beschermd onder het Duitse huurrecht.',
		'Read More \u2192': 'Lees meer \u2192',

		'DIRECT SALE VS. OPEN MARKET': 'DIRECTE VERKOOP VS. OPEN MARKT',
		'Why selling a tenanted property to Huurbaken is simpler.': 'Waarom verkopen aan Huurbaken eenvoudiger is.',
		'In Germany, regular homebuyers hesitate to buy rented homes. Broker campaigns drag on for months with repeated viewings, tenant anxiety, and high commission fees. We buy directly as an experienced residential investor.':
			'In Duitsland twijfelen reguliere kopers bij verhuurde woningen. Makelaarstrajecten duren maanden met talloze bezichtigingen, onrust bij huurders en hoge courtages. Wij kopen rechtstreeks als ervaren vastgoedbelegger.',
		'See our process in detail \u2192': 'Bekijk ons proces in detail \u2192',
		'What Matters Most': 'Wat het meest telt',
		'Direct to Huurbaken': 'Direct aan Huurbaken',
		'Traditional Broker': 'Traditionele makelaar',
		'Speed & Timing': 'Snelheid & timing',
		'Offer in 48 hours \u00b7 Close in 4\u20138 weeks': 'Bod binnen 48 uur \u00b7 Overdracht in 4\u20138 weken',
		'Typically 6\u201312 months on open market': 'Gemiddeld 6\u201312 maanden op de open markt',
		'Broker Commission': 'Makelaarscourtage',
		'0% commission \u2014 we buy with own capital': '0% courtage \u2014 wij kopen met eigen kapitaal',
		'3.57% \u2013 7.14% agency fees': '3,57% \u2013 7,14% makelaarskosten',
		'Tenant Privacy': 'Privacy van huurders',
		'One discreet visit \u2014 no public listings': 'E\u00e9n discreet bezoek \u2014 geen openbare advertenties',
		'Public ads & dozens of viewings': 'Openbare advertenties & tientallen bezichtigingen',
		'Maintenance & Leases': 'Onderhoud & huurcontracten',
		'Bought as-is \u2014 no renovations required': 'Aankoop in huidige staat \u2014 geen renovatie nodig',
		'Pressure to vacate or refurbish first': 'Druk om eerst te ontruimen of te renoveren',

		'WHAT WE BUY': 'WAT WIJ KOPEN',
		'From one rented flat to an entire residential building.': 'Van \u00e9\u00e9n verhuurd appartement tot een compleet woongebouw.',
		'Whether you own a single tenanted apartment, a multi-family block, or an inherited estate anywhere in Germany \u2014 we evaluate every asset directly.':
			'Of u nu \u00e9\u00e9n verhuurd appartement, een meergezinswoning of een ge\u00ebrfde portefeuille in Duitsland bezit \u2014 wij beoordelen elk object direct.',
		'GERMAN TENANCY LAW': 'DUITS HUURRECHT',
		'Tenants stay. We buy as-is.': 'Huurders blijven. Wij kopen in huidige staat.',
		'No renovation \u00b7 No vacancy needed \u00b7 German notary transfer': 'Geen renovatie \u00b7 Geen leegstand nodig \u00b7 Duitse notaris',
		'Rented Houses': 'Verhuurde woningen',
		'Single-family and semi-detached rented homes (Einfamilienh\u00e4user) with long-term tenants.':
			'Verhuurde eengezinswoningen en twee-onder-een-kapwoningen (Einfamilienh\u00e4user) met vaste huurders.',
		'Sell a rented house \u2192': 'Verkoop een verhuurde woning \u2192',
		'Rented Apartments / Flats': 'Verhuurde appartementen',
		'Individual tenanted condominiums (Eigentumswohnungen) or small apartment packages across Germany.':
			'Losse verhuurde appartementen (Eigentumswohnungen) of kleinere pakketten in heel Duitsland.',
		'Sell a rented flat \u2192': 'Verkoop een verhuurd appartement \u2192',
		'Apartment Buildings (MFH)': 'Appartementengebouwen (MFH)',
		'Multi-family residential blocks (Mehrfamilienh\u00e4user) from 3 to 40+ units, including mixed-use corner houses.':
			'Meergezinswoningen (Mehrfamilienh\u00e4user) van 3 tot 40+ eenheden, inclusief woon-winkelpanden.',
		'Sell an apartment building \u2192': 'Verkoop een appartementengebouw \u2192',
		'Multiple Properties & Estates': 'Meerdere panden & nalatenschappen',
		'Inherited estates, cross-border portfolios, or multiple German holdings transferred in one discreet deal.':
			'Nalatenschappen, grensoverschrijdende portefeuilles of meerdere Duitse panden in \u00e9\u00e9n discrete transactie.',
		'Sell a portfolio \u2192': 'Verkoop een portefeuille \u2192',

		'HOW IT WORKS': 'HOE HET WERKT',
		'From your inquiry to German notary \u2014 calmly and directly.': 'Van uw aanvraag tot Duitse notaris \u2014 rustig en direct.',
		'Average time to initial offer: 48 hours': 'Gemiddelde reactietijd voor eerste bod: 48 uur',
		'Leave Your Details': 'Laat uw gegevens achter',
		'Complete the short confidential form with your city, property type, and contact info.':
			'Vul het korte vertrouwelijke formulier in met plaats, type pand en uw contactgegevens.',
		'Personal Contact (48h)': 'Persoonlijk contact (48u)',
		'An acquisition partner contacts you personally in English or Dutch with a transparent initial offer.':
			'Een aankooppartner neemt persoonlijk in het Nederlands of Engels contact op met een heldere eerste indicatie.',
		'One Discreet Visit': 'E\u00e9n discreet bezoek',
		'A single calm walkthrough or document review \u2014 zero disturbance to your existing tenants.':
			'E\u00e9n rustige bezichtiging of documentbeoordeling \u2014 zonder enige overlast voor uw huurders.',
		'Notary & Payout': 'Notaris & uitbetaling',
		'Clean notarized signing before a German Notar with verified capital and direct bank transfer.':
			'Duidelijke overdracht bij een Duitse notaris met aangetoonde financiering en directe uitbetaling.',

		// Properties Section
		'RECENT ACQUISITIONS': 'RECENTE AANKOPEN',
		'ACQUISITION PORTFOLIO': 'AANKOOPPORTEFEUILLE',
		'A selection of our properties.': 'Een selectie van onze panden.',
		'Examples of rented apartments, houses, and multi-family residential buildings we have acquired directly across Germany.':
			'Voorbeelden van verhuurde appartementen, woningen en woongebouwen die wij rechtstreeks in Duitsland hebben aangekocht.',
		'Representative rented houses, apartments, and multi-family buildings acquired directly from private owners across Germany.':
			'Representatieve verhuurde woningen, appartementen en woongebouwen direct aangekocht van particuliere eigenaren in Duitsland.',

		'CONFIDENTIAL ASSESSMENT': 'VERTROUWELIJKE WAARDERING',
		'CONFIDENTIAL VALUATION': 'VERTROUWELIJKE WAARDERING',
		'Leave your details. We will contact you discreetly within 48 hours.':
			'Laat uw gegevens achter. Wij nemen binnen 48 uur discreet contact op.',
		'No obligation, zero brokerage fees, and complete discretion for you and your tenants.':
			'Geheel vrijblijvend, 0% makelaarskosten en volledige discretie voor u en uw huurders.',
		'DIRECT ACQUISITION DESK': 'DIRECTE AANKOOPDESK',
		'Phone / WhatsApp': 'Telefoon / WhatsApp',
		'Email': 'E-mail',
		'Languages': 'Talen',
		'English \u00b7 Nederlands \u00b7 Deutsch': 'Nederlands \u00b7 Engels \u00b7 Duits',
		'Your details are treated with strict confidentiality and are never shared with brokers or third parties.':
			'Uw gegevens worden strikt vertrouwelijk behandeld en nooit gedeeld met makelaars of derden.',
		'1. TELL US ABOUT YOUR PROPERTY': '1. VERTEL ONS OVER UW PAND',
		'2. YOUR CONTACT DETAILS': '2. UW CONTACTGEGEVENS',
		'Property Type': 'Type vastgoed',
		'Rented House': 'Verhuurde woning',
		'Rented Flat': 'Verhuurd appartement',
		'Apartment Building': 'Appartementengebouw',
		'Multiple Properties': 'Meerdere panden',
		'City or Postal Code': 'Plaats of postcode',
		'Approx. Units': 'Aantal eenheden',
		'Annual Rent (Optional)': 'Jaarhuur (optioneel)',
		'Full Name': 'Volledige naam',
		'Email Address': 'E-mailadres',
		'Preferred Language': 'Voorkeurstaal',
		'Message (Optional)': 'Bericht (optioneel)',
		'100% confidential \u00b7 Response within 48 hours': '100% vertrouwelijk \u00b7 Reactie binnen 48 uur',
		'Request Valuation \u2192': 'Waardering aanvragen \u2192',

		'COMMON QUESTIONS': 'VEELGESTELDE VRAGEN',
		'Common questions from property owners.': 'Veelgestelde vragen van vastgoedeigenaren.',
		'Clear answers before we speak.': 'Heldere antwoorden voordat we spreken.',
		'Do I have to inform my tenants before selling?': 'Moet ik mijn huurders vooraf informeren over de verkoop?',
		'No. Under German law (Kauf bricht nicht Miete), existing rental contracts remain completely untouched. We handle valuation and due diligence discreetly without contacting or unsettling your tenants.':
			'Nee. Volgens het Duitse huurrecht (Kauf bricht nicht Miete) blijven bestaande huurcontracten volledig ongewijzigd. Wij verzorgen de waardering discreet zonder uw huurders te benaderen of te verontrusten.',
		'My building needs maintenance or has older leases \u2014 will you still buy?':
			'Mijn pand heeft achterstallig onderhoud of oude huurcontracten \u2014 koopt u toch?',
		'Yes. We buy rented properties strictly as-is. Whether your building has deferred maintenance, long-standing leases, or partial vacancies, we evaluate it directly without asking you to renovate first.':
			'Ja. Wij kopen verhuurde panden in de huidige staat. Of het nu gaat om achterstallig onderhoud, langlopende huurcontracten of gedeeltelijke leegstand \u2014 u hoeft niets te renoveren.',
		'Are you a real estate broker or a direct investor?': 'Bent u een makelaar of een directe koper?',
		'We are a direct residential buyer purchasing with our own capital \u2014 not a broker or agency. You pay 0% commission and deal directly with the decision-makers from first call to German notary.':
			'Wij zijn een directe vastgoedkoper die uit eigen middelen aankoopt \u2014 geen makelaar. U betaalt 0% courtage en spreekt direct met de beslissers van eerste gesprek tot Duitse notaris.',
		'What happens after I submit the form?': 'Wat gebeurt er nadat ik het formulier heb verstuurd?',
		'Within 48 hours, an acquisition partner reaches out personally (in English, Dutch, or German) to discuss your property and provide a transparent, non-binding initial offer.':
			'Binnen 48 uur neemt een aankooppartner persoonlijk contact met u op (in het Nederlands, Engels of Duits) om uw pand te bespreken en een vrijblijvende eerste prijsindicatie te geven.',

		// Footer
		'Huurbaken \u2014 Direct Property Buyer': 'Huurbaken \u2014 Directe Vastgoedkoper',
		'Huurbaken - Direct Property Buyer': 'Huurbaken \u2014 Directe Vastgoedkoper',
		'Privacy Policy': 'Privacybeleid',
		'Imprint': 'Colofon',

		// Added translations (v3.13)
		'Skip to content': 'Naar de inhoud',
		'Your trusted real estate partner': 'Uw betrouwbare vastgoedpartner',
		'A direct way to sale': 'Een directe manier om',
		'A direct way to sell': 'Een directe manier om',
		'your ranted property.': 'uw verhuurde pand te verkopen.',
		'your rented property.': 'uw verhuurde pand te verkopen.',
		'We buy your rented apartments, houses, and residential buildings from private owners across Germany. Your tenants can remain in same place, and you can sell without the need for brokers or public listings.':
			'Wij kopen uw verhuurde appartementen, woningen en woongebouwen rechtstreeks van particuliere eigenaren in heel Duitsland. Uw huurders kunnen blijven wonen waar ze wonen en u verkoopt zonder makelaars of openbare advertenties.',
		'Existing leases remain untouched.': 'Bestaande huurcontracten blijven ongewijzigd.',
		'Existing tenants are staying protected.': 'Bestaande huurders blijven beschermd.',
		'Sell directly with us': 'Verkoop rechtstreeks aan ons',
		'A simpler way to sell your property, from zero to endings.': 'Een eenvoudigere manier om uw pand te verkopen, van eerste contact tot afronding.',
		'No Obligation. Just a Conversation.': 'Geen verplichtingen. Slechts een gesprek.',
		'Personal Contact': 'Persoonlijk contact',
		'Our latest properties.': 'Onze recente panden.',
		'Leave your details. We will contact you very soon.': 'Laat uw gegevens achter. Wij nemen zeer binnenkort contact met u op.',
		'Your property details used only to assess your inquiry.': 'Uw pandgegevens worden uitsluitend gebruikt om uw aanvraag te beoordelen.',
		'Huurbaken - Direct Property Acquisitions': 'Huurbaken - Directe Vastgoedaankoop',
		'Ready to sell Contact us! - info@huurbaken.com - +49 30 5683 7890': 'Klaar om te verkopen? Neem contact met ons op! - info@huurbaken.com - +49 30 5683 7890',
		'\u00a9 2026 Huurbaken GmbH. All rights reserved.': '\u00a9 2026 Huurbaken GmbH. Alle rechten voorbehouden.',

		// Form messages
		'Thank you. We have received your confidential inquiry and will respond within 48 hours.': 'Hartelijk dank. Wij hebben uw vertrouwelijke aanvraag ontvangen en reageren binnen 48 uur.',
		'This field is required.': 'Dit veld is verplicht.',
		'This field is required': 'Dit veld is verplicht',
		'Please enter a valid email address.': 'Voer een geldig e-mailadres in.',
		'Please enter a valid email address': 'Voer een geldig e-mailadres in',

		// Privacy policy page
		'1. Who is responsible': '1. Wie is verantwoordelijk',
		'Email: info@huurbaken.com': 'E-mail: info@huurbaken.com',
		'Phone: +49 30 5683 7890': 'Telefoon: +49 30 5683 7890',
		'This policy explains how we handle your personal data when you visit our website or send us an inquiry.': 'Dit beleid legt uit hoe wij omgaan met uw persoonsgegevens wanneer u onze website bezoekt of ons een aanvraag stuurt.',
		'2. What data we collect and why': '2. Welke gegevens wij verzamelen en waarom',
		'a) Your inquiry form': 'a) Uw aanvraagformulier',
		'When you submit the assessment form, we collect:': 'Wanneer u het waarderingsformulier verzendt, verzamelen wij:',
		'– Property type (rented house, rented apartment, apartment building, multiple properties)': '– Type vastgoed (verhuurde woning, verhuurd appartement, appartementengebouw, meerdere panden)',
		'– City or postcode, number of units, and annual rent (optional)': '– Plaats of postcode, aantal eenheden en jaarhuur (optioneel)',
		'– Your full name, phone or WhatsApp number, and email address': '– Uw volledige naam, telefoon- of WhatsApp-nummer en e-mailadres',
		'– Your preferred language (English, Dutch, German)': '– Uw voorkeurstaal (Engels, Nederlands, Duits)',
		'– Your message (optional)': '– Uw bericht (optioneel)',
		'b) Contact via email or phone': 'b) Contact via e-mail of telefoon',
		'If you write or call us, we use your details only to answer you.': 'Als u ons schrijft of belt, gebruiken wij uw gegevens uitsluitend om u te antwoorden.',
		'c) Technical data (server logs)': 'c) Technische gegevens (serverlogs)',
		'd) Language preference': 'd) Taalvoorkeur',
		'When you switch between English and Dutch, your choice is saved in your browser (local storage, key hb_lang) so the site opens in your language. It stays on your device and is not sent to us. You can delete it in your browser settings.': 'Wanneer u schakelt tussen Engels en Nederlands, wordt uw keuze in uw browser opgeslagen (lokale opslag, sleutel hb_lang), zodat de site in uw taal opent. Dit blijft op uw apparaat en wordt niet naar ons verzonden. U kunt het verwijderen in uw browserinstellingen.',
		'e) Fonts': 'e) Lettertypen',
		'3. Who receives your data': '3. Wie uw gegevens ontvangt',
		'– Our team: only staff who handle inquiries.': '– Ons team: uitsluitend medewerkers die aanvragen behandelen.',
		'– Property professionals, notaries, or valuers: only if you agree to a sale process and only as needed.': '– Vastgoedprofessionals, notarissen of taxateurs: alleen als u akkoord gaat met een verkoopproces en alleen voor zover nodig.',
		'– Authorities: only if the law requires it.': '– Autoriteiten: alleen als de wet dit vereist.',
		'We do not sell your data and do not share it with brokers or advertisers.': 'Wij verkopen uw gegevens niet en delen ze niet met makelaars of adverteerders.',
		'4. Transfers outside the EU/EEA': '4. Doorgifte buiten de EU/EER',
		'5. Cookies': '5. Cookies',
		'6. Automated decisions': '6. Geautomatiseerde besluitvorming',
		'7. Your rights': '7. Uw rechten',
		'8. Data security': '8. Gegevensbeveiliging',
		'9. Providing your data': '9. Verstrekking van uw gegevens',
		'10. Changes': '10. Wijzigingen'
	};

	const NL_PLACEHOLDERS = {
		'e.g., Berlin or 40477': 'bijv. Berlijn of 40477',
		'e.g., 6': 'bijv. 6',
		'e.g., \u20ac65,000': 'bijv. \u20ac65.000',
		'Share tenancy details, desired timeline, or anything we should know...': 'Deel verhuurgegevens, gewenste planning of opmerkingen...'
	};

	const originalTexts = new WeakMap();
	const originalPlaceholders = new WeakMap();

	function normalize(str) {
		return (str || '').replace(/\s+/g, ' ').trim();
	}

	function translateTextNodes(root, lang) {
		const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
			acceptNode: (node) => {
				const parent = node.parentElement;
				if (!parent) return NodeFilter.FILTER_REJECT;
				const tag = parent.tagName;
				if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT' || tag === 'TEXTAREA') {
					return NodeFilter.FILTER_REJECT;
				}
				if (parent.closest('#wpadminbar')) return NodeFilter.FILTER_REJECT;
				return normalize(node.nodeValue) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
			}
		});

		const nodes = [];
		let cur;
		while ((cur = walker.nextNode())) {
			nodes.push(cur);
		}

		nodes.forEach((node) => {
			if (!originalTexts.has(node)) {
				originalTexts.set(node, node.nodeValue);
			}
			const orig = originalTexts.get(node);
			if (lang === 'en') {
				if (node.nodeValue !== orig) node.nodeValue = orig;
				return;
			}
			const key = normalize(orig);
			if (Object.prototype.hasOwnProperty.call(NL_DICT, key)) {
				const leading = (orig.match(/^\s*/) || [''])[0];
				const trailing = (orig.match(/\s*$/) || [''])[0];
				const translated = leading + NL_DICT[key] + trailing;
				if (node.nodeValue !== translated) node.nodeValue = translated;
			}
		});

		root.querySelectorAll('input[placeholder], textarea[placeholder]').forEach((el) => {
			if (!originalPlaceholders.has(el)) {
				originalPlaceholders.set(el, el.getAttribute('placeholder') || '');
			}
			const origPh = originalPlaceholders.get(el);
			if (lang === 'en') {
				el.setAttribute('placeholder', origPh);
			} else if (Object.prototype.hasOwnProperty.call(NL_PLACEHOLDERS, normalize(origPh))) {
				el.setAttribute('placeholder', NL_PLACEHOLDERS[normalize(origPh)]);
			}
		});
	}

	function updateLangButtons(lang) {
		document.querySelectorAll('.hb-lang-switch .hb-lang-btn').forEach((btn) => {
			const label = normalize(btn.textContent).toLowerCase();
			const isActive = label === lang;
			btn.classList.toggle('is-active', isActive);
			if (isActive) {
				btn.setAttribute('aria-current', 'true');
			} else {
				btn.removeAttribute('aria-current');
			}
		});
	}

	let currentLang = 'en';

	function applyLanguage(lang, updateUrl) {
		currentLang = lang === 'nl' ? 'nl' : 'en';
		document.documentElement.lang = currentLang === 'nl' ? 'nl-NL' : 'en-US';
		try {
			window.localStorage.setItem('hb_lang', currentLang);
		} catch (e) {}

		updateLangButtons(currentLang);
		translateTextNodes(document.body, currentLang);

		if (updateUrl && window.history && window.history.replaceState) {
			try {
				const url = new URL(window.location.href);
				if (currentLang === 'nl') {
					url.searchParams.set('lang', 'nl');
				} else {
					url.searchParams.delete('lang');
				}
				window.history.replaceState({}, '', url.toString());
			} catch (e) {}
		}
	}

	function detectInitialLang() {
		try {
			const params = new URLSearchParams(window.location.search);
			const urlLang = (params.get('lang') || '').toLowerCase();
			if (urlLang === 'nl' || urlLang === 'en') return urlLang;
			const saved = (window.localStorage.getItem('hb_lang') || '').toLowerCase();
			if (saved === 'nl' || saved === 'en') return saved;
		} catch (e) {}
		return 'en';
	}

	document.querySelectorAll('.hb-lang-switch .hb-lang-btn').forEach((btn) => {
		btn.addEventListener('click', (e) => {
			e.preventDefault();
			const target = normalize(btn.textContent).toLowerCase() === 'nl' ? 'nl' : 'en';
			applyLanguage(target, true);
		});
	});

	const metformRoot = document.querySelector('.hb-metform-embed');
	if (metformRoot && 'MutationObserver' in window) {
		let debounceId = null;
		const observer = new MutationObserver(() => {
			if (currentLang !== 'nl') return;
			window.clearTimeout(debounceId);
			debounceId = window.setTimeout(() => {
				translateTextNodes(metformRoot, 'nl');
			}, 80);
		});
		observer.observe(metformRoot, { childList: true, subtree: true });
	}

	const initialLang = detectInitialLang();
	if (initialLang === 'nl') {
		applyLanguage('nl', false);
		window.setTimeout(() => translateTextNodes(document.body, 'nl'), 600);
	} else {
		updateLangButtons('en');
	}
})();
