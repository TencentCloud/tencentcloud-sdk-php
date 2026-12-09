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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ChatMultimodalOCR请求参数结构体
 *
 * @method string getModel() 获取<p>模型名称，当前仅支持 youtu-vl-ocr。</p>
 * @method void setModel(string $Model) 设置<p>模型名称，当前仅支持 youtu-vl-ocr。</p>
 * @method array getMessages() 获取<p>对话消息数组。至少包含一条 Role=user 的消息，且 user 消息中必须包含一张图片（通过 Contents 中 Type=image_url 的元素传入）。</p>
 * @method void setMessages(array $Messages) 设置<p>对话消息数组。至少包含一条 Role=user 的消息，且 user 消息中必须包含一张图片（通过 Contents 中 Type=image_url 的元素传入）。</p>
 * @method boolean getStream() 获取<p>是否以流式 SSE 返回。</p><p>- false（默认）：同步返回 JSON；</p><p>- true：返回 text/event-stream 流，服务端每 15 秒发送一次心跳帧，核心计算完成后一次性下发结果帧与终止帧。</p><p>当 OCR 整链路耗时可能超过云网关同步超时（30 秒）时建议开启。</p>
 * @method void setStream(boolean $Stream) 设置<p>是否以流式 SSE 返回。</p><p>- false（默认）：同步返回 JSON；</p><p>- true：返回 text/event-stream 流，服务端每 15 秒发送一次心跳帧，核心计算完成后一次性下发结果帧与终止帧。</p><p>当 OCR 整链路耗时可能超过云网关同步超时（30 秒）时建议开启。</p>
 * @method float getTemperature() 获取<p>采样温度，可选，默认 0。</p>
 * @method void setTemperature(float $Temperature) 设置<p>采样温度，可选，默认 0。</p>
 * @method integer getMaxTokens() 获取<p>最大输出 Token 数，可选，默认 4096。</p>
 * @method void setMaxTokens(integer $MaxTokens) 设置<p>最大输出 Token 数，可选，默认 4096。</p>
 */
class ChatMultimodalOCRRequest extends AbstractModel
{
    /**
     * @var string <p>模型名称，当前仅支持 youtu-vl-ocr。</p>
     */
    public $Model;

    /**
     * @var array <p>对话消息数组。至少包含一条 Role=user 的消息，且 user 消息中必须包含一张图片（通过 Contents 中 Type=image_url 的元素传入）。</p>
     */
    public $Messages;

    /**
     * @var boolean <p>是否以流式 SSE 返回。</p><p>- false（默认）：同步返回 JSON；</p><p>- true：返回 text/event-stream 流，服务端每 15 秒发送一次心跳帧，核心计算完成后一次性下发结果帧与终止帧。</p><p>当 OCR 整链路耗时可能超过云网关同步超时（30 秒）时建议开启。</p>
     */
    public $Stream;

    /**
     * @var float <p>采样温度，可选，默认 0。</p>
     */
    public $Temperature;

    /**
     * @var integer <p>最大输出 Token 数，可选，默认 4096。</p>
     */
    public $MaxTokens;

    /**
     * @param string $Model <p>模型名称，当前仅支持 youtu-vl-ocr。</p>
     * @param array $Messages <p>对话消息数组。至少包含一条 Role=user 的消息，且 user 消息中必须包含一张图片（通过 Contents 中 Type=image_url 的元素传入）。</p>
     * @param boolean $Stream <p>是否以流式 SSE 返回。</p><p>- false（默认）：同步返回 JSON；</p><p>- true：返回 text/event-stream 流，服务端每 15 秒发送一次心跳帧，核心计算完成后一次性下发结果帧与终止帧。</p><p>当 OCR 整链路耗时可能超过云网关同步超时（30 秒）时建议开启。</p>
     * @param float $Temperature <p>采样温度，可选，默认 0。</p>
     * @param integer $MaxTokens <p>最大输出 Token 数，可选，默认 4096。</p>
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Messages",$param) and $param["Messages"] !== null) {
            $this->Messages = [];
            foreach ($param["Messages"] as $key => $value){
                $obj = new Message();
                $obj->deserialize($value);
                array_push($this->Messages, $obj);
            }
        }

        if (array_key_exists("Stream",$param) and $param["Stream"] !== null) {
            $this->Stream = $param["Stream"];
        }

        if (array_key_exists("Temperature",$param) and $param["Temperature"] !== null) {
            $this->Temperature = $param["Temperature"];
        }

        if (array_key_exists("MaxTokens",$param) and $param["MaxTokens"] !== null) {
            $this->MaxTokens = $param["MaxTokens"];
        }
    }
}
