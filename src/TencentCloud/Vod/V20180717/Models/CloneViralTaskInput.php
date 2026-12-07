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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 爆款复刻任务输入信息。
 *
 * @method array getFileInfos() 获取<p>爆款复刻输入文件信息。</p>
 * @method void setFileInfos(array $FileInfos) 设置<p>爆款复刻输入文件信息。</p>
 * @method string getMode() 获取<p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
 * @method void setMode(string $Mode) 设置<p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
 * @method CloneViralProduct getProduct() 获取<p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
 * @method void setProduct(CloneViralProduct $Product) 设置<p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
 * @method CloneViralContent getContent() 获取<p>内容/风格相关参数。</p>
 * @method void setContent(CloneViralContent $Content) 设置<p>内容/风格相关参数。</p>
 * @method CloneViralPersona getPersona() 获取<p>模特形象相关参数。</p>
 * @method void setPersona(CloneViralPersona $Persona) 设置<p>模特形象相关参数。</p>
 * @method CloneViralReference getReference() 获取<p>其他参考素材（如背景、服装）。</p>
 * @method void setReference(CloneViralReference $Reference) 设置<p>其他参考素材（如背景、服装）。</p>
 * @method CloneViralOutputConfig getOutputConfig() 获取<p>输出配置信息。</p>
 * @method void setOutputConfig(CloneViralOutputConfig $OutputConfig) 设置<p>输出配置信息。</p>
 */
class CloneViralTaskInput extends AbstractModel
{
    /**
     * @var array <p>爆款复刻输入文件信息。</p>
     */
    public $FileInfos;

    /**
     * @var string <p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
     */
    public $Mode;

    /**
     * @var CloneViralProduct <p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
     */
    public $Product;

    /**
     * @var CloneViralContent <p>内容/风格相关参数。</p>
     */
    public $Content;

    /**
     * @var CloneViralPersona <p>模特形象相关参数。</p>
     */
    public $Persona;

    /**
     * @var CloneViralReference <p>其他参考素材（如背景、服装）。</p>
     */
    public $Reference;

    /**
     * @var CloneViralOutputConfig <p>输出配置信息。</p>
     */
    public $OutputConfig;

    /**
     * @param array $FileInfos <p>爆款复刻输入文件信息。</p>
     * @param string $Mode <p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
     * @param CloneViralProduct $Product <p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
     * @param CloneViralContent $Content <p>内容/风格相关参数。</p>
     * @param CloneViralPersona $Persona <p>模特形象相关参数。</p>
     * @param CloneViralReference $Reference <p>其他参考素材（如背景、服装）。</p>
     * @param CloneViralOutputConfig $OutputConfig <p>输出配置信息。</p>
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
        if (array_key_exists("FileInfos",$param) and $param["FileInfos"] !== null) {
            $this->FileInfos = [];
            foreach ($param["FileInfos"] as $key => $value){
                $obj = new CloneViralInputFileInfo();
                $obj->deserialize($value);
                array_push($this->FileInfos, $obj);
            }
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = new CloneViralProduct();
            $this->Product->deserialize($param["Product"]);
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = new CloneViralContent();
            $this->Content->deserialize($param["Content"]);
        }

        if (array_key_exists("Persona",$param) and $param["Persona"] !== null) {
            $this->Persona = new CloneViralPersona();
            $this->Persona->deserialize($param["Persona"]);
        }

        if (array_key_exists("Reference",$param) and $param["Reference"] !== null) {
            $this->Reference = new CloneViralReference();
            $this->Reference->deserialize($param["Reference"]);
        }

        if (array_key_exists("OutputConfig",$param) and $param["OutputConfig"] !== null) {
            $this->OutputConfig = new CloneViralOutputConfig();
            $this->OutputConfig->deserialize($param["OutputConfig"]);
        }
    }
}
