import sys,xml.etree.ElementTree as E
def c(n): return {(f.get('name'),l.get('num')):int(l.get('count'))>0 for f in E.parse(n).getroot().iter('file') for l in f.iter('line') if l.get('type')=='stmt'}
a,b=c('build/old.xml'),c('build/new.xml')
print('RESULT statements old',len(a),'covered',sum(a.values()),'new',len(b),'covered',sum(b.values()),'different lines',sum(a.get(k)!=b.get(k) for k in set(a)|set(b)))
