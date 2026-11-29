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
namespace TencentCloud\Trtc\V20190722\Models;
use TencentCloud\Common\AbstractModel;

/**
 * VoiceDesign请求参数结构体
 *
 * @method integer getSdkAppId() 获取<p>TRTC的SdkAppId</p>
 * @method void setSdkAppId(integer $SdkAppId) 设置<p>TRTC的SdkAppId</p>
 * @method string getVoiceName() 获取<p>音色名字</p>
 * @method void setVoiceName(string $VoiceName) 设置<p>音色名字</p>
 * @method string getPrompt() 获取<p>音色描述</p>
 * @method void setPrompt(string $Prompt) 设置<p>音色描述</p>
 * @method string getPreviewText() 获取<p>试听文本</p>
 * @method void setPreviewText(string $PreviewText) 设置<p>试听文本</p>
 * @method string getModel() 获取<p>音色设计模型，目前仅支持flow_01_ex，请传入flow_01_ex</p>
 * @method void setModel(string $Model) 设置<p>音色设计模型，目前仅支持flow_01_ex，请传入flow_01_ex</p>
 * @method string getExtraParams() 获取<p>拓展参数</p>
 * @method void setExtraParams(string $ExtraParams) 设置<p>拓展参数</p>
 */
class VoiceDesignRequest extends AbstractModel
{
    /**
     * @var integer <p>TRTC的SdkAppId</p>
     */
    public $SdkAppId;

    /**
     * @var string <p>音色名字</p>
     */
    public $VoiceName;

    /**
     * @var string <p>音色描述</p>
     */
    public $Prompt;

    /**
     * @var string <p>试听文本</p>
     */
    public $PreviewText;

    /**
     * @var string <p>音色设计模型，目前仅支持flow_01_ex，请传入flow_01_ex</p>
     */
    public $Model;

    /**
     * @var string <p>拓展参数</p>
     */
    public $ExtraParams;

    /**
     * @param integer $SdkAppId <p>TRTC的SdkAppId</p>
     * @param string $VoiceName <p>音色名字</p>
     * @param string $Prompt <p>音色描述</p>
     * @param string $PreviewText <p>试听文本</p>
     * @param string $Model <p>音色设计模型，目前仅支持flow_01_ex，请传入flow_01_ex</p>
     * @param string $ExtraParams <p>拓展参数</p>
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
        if (array_key_exists("SdkAppId",$param) and $param["SdkAppId"] !== null) {
            $this->SdkAppId = $param["SdkAppId"];
        }

        if (array_key_exists("VoiceName",$param) and $param["VoiceName"] !== null) {
            $this->VoiceName = $param["VoiceName"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("PreviewText",$param) and $param["PreviewText"] !== null) {
            $this->PreviewText = $param["PreviewText"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("ExtraParams",$param) and $param["ExtraParams"] !== null) {
            $this->ExtraParams = $param["ExtraParams"];
        }
    }
}
