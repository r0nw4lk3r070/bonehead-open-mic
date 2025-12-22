import "./common.tsp"; 

model OpenMic extends Timestamps {
  @visibility("read")
  @key
  id: int32;

  name: string;
  description: string;
}
