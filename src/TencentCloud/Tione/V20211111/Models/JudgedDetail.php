<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型的回答与打分详情
 *
 * @method string getRequest() 获取待评测模型的输入，JSON字符串。例如：
```json
{
      "messages":[
           {"role":"system","content":"xxx"},
           {"role":"user","content":"1+1=?"},
           {"role":"assistant","content":"2"},
           {"role":"user","content":"1+2=?"},
           {"role":"assistant","content":"3"}],
      "seed":123
}
```
 * @method void setRequest(string $Request) 设置待评测模型的输入，JSON字符串。例如：
```json
{
      "messages":[
           {"role":"system","content":"xxx"},
           {"role":"user","content":"1+1=?"},
           {"role":"assistant","content":"2"},
           {"role":"user","content":"1+2=?"},
           {"role":"assistant","content":"3"}],
      "seed":123
}
```
 * @method PipelineDetailedResults getPipelineDetailedResults() 获取裁判模型打分详情
 * @method void setPipelineDetailedResults(PipelineDetailedResults $PipelineDetailedResults) 设置裁判模型打分详情
 * @method array getResponses() 获取待评测模型的回答，JSON字符串列表
 * @method void setResponses(array $Responses) 设置待评测模型的回答，JSON字符串列表
 */
class JudgedDetail extends AbstractModel
{
    /**
     * @var string 待评测模型的输入，JSON字符串。例如：
```json
{
      "messages":[
           {"role":"system","content":"xxx"},
           {"role":"user","content":"1+1=?"},
           {"role":"assistant","content":"2"},
           {"role":"user","content":"1+2=?"},
           {"role":"assistant","content":"3"}],
      "seed":123
}
```
     */
    public $Request;

    /**
     * @var PipelineDetailedResults 裁判模型打分详情
     */
    public $PipelineDetailedResults;

    /**
     * @var array 待评测模型的回答，JSON字符串列表
     */
    public $Responses;

    /**
     * @param string $Request 待评测模型的输入，JSON字符串。例如：
```json
{
      "messages":[
           {"role":"system","content":"xxx"},
           {"role":"user","content":"1+1=?"},
           {"role":"assistant","content":"2"},
           {"role":"user","content":"1+2=?"},
           {"role":"assistant","content":"3"}],
      "seed":123
}
```
     * @param PipelineDetailedResults $PipelineDetailedResults 裁判模型打分详情
     * @param array $Responses 待评测模型的回答，JSON字符串列表
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Request",$param) and $param["Request"] !== null) {
            $this->Request = $param["Request"];
        }

        if (array_key_exists("PipelineDetailedResults",$param) and $param["PipelineDetailedResults"] !== null) {
            $this->PipelineDetailedResults = new PipelineDetailedResults();
            $this->PipelineDetailedResults->deserialize($param["PipelineDetailedResults"]);
        }

        if (array_key_exists("Responses",$param) and $param["Responses"] !== null) {
            $this->Responses = $param["Responses"];
        }
    }
}
