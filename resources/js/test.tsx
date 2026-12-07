export function testTsx(userInput: string) {
  eval(userInput);
  return <div dangerouslySetInnerHTML={{ __html: userInput }} />;
}