from pathlib import Path
import shutil,re,json
root=Path(__file__).resolve().parent
src=root/'source';out=root/'public'
out.mkdir(exist_ok=True)
for folder in ['images','content/images','assets/css']:
 shutil.copytree(src/folder,out/folder,dirs_exist_ok=True)
template=(src/'index.php').read_text()
template=template[template.index('<!DOCTYPE html>'):]
desc=re.search(r'\$desc = "([^"]+)"', (src/'index.php').read_text()).group(1)
pages=['home','film','makers','watch']
for i,page in enumerate(pages):
 text=template.replace('<?php echo $desc; ?>',desc)
 text=re.sub(r'<\?php if\(\$css\).*?\?>',f'<link rel="stylesheet" href="/assets/css/{page}.sub.css">' if (src/f'assets/css/{page}.sub.css').exists() else '',text)
 text=text.replace("<?php echo $error ? 'error' : $page; ?>",page)
 nav=''.join(f'<a href="/{p if p!="home" else ""}" class="{("active " if p==page else "")}link-{p}">{p}</a>' for p in pages)
 text=re.sub(r'<\?php foreach\(\$pages.*?\?>',nav,text,flags=re.S)
 text=re.sub(r'<\?php\s+if\(!\$error\).*?<\? } \?>',lambda m:(src/f'content/{page}.sub.php').read_text(),text,flags=re.S)
 text=re.sub(r'<\?php\s+\$prev = \$next.*?\?>','',text,flags=re.S)
 for direction,j in [('prev',i-1),('next',i+1)]:
  pat=r'<\?php if\(\$'+direction+r'!==false\)\{ \?>(.*?)<\?php } \?>'
  def footer(m):
   if not 0<=j<len(pages):return ''
   return m.group(1).replace('<?php echo '+ '$'+direction+'; ?>',pages[j]).replace('<?php echo ucwords($'+direction+'); ?>',pages[j].title())
  text=re.sub(pat,footer,text,flags=re.S)
 text=re.sub(r'<div id="fb-root"></div>.*?</script>\s*<script>FB.init.*?</script>','',text,flags=re.S)
 text=text.replace('http://player.vimeo.com','https://player.vimeo.com')
 text=text.replace('<meta charset="utf-8" />','<meta charset="utf-8" /><meta name="robots" content="noindex, nofollow" />')
 assert '<?' not in text, page
 target=out/('index.html' if page=='home' else page+'.html');target.write_text(text)
(out/'robots.txt').write_text('User-agent: *\nDisallow: /\n')
print('Built 4 original public pages')
