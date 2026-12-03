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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 图像通用物体擦除配置
 *
 * @method string getSwitch() 获取<p>能力配置开关，可选值：</p><p>ON：开启；<br>OFF：关闭。<br>默认值：ON。</p>
 * @method void setSwitch(string $Switch) 设置<p>能力配置开关，可选值：</p><p>ON：开启；<br>OFF：关闭。<br>默认值：ON。</p>
 * @method MediaInputInfo getMaskInfo() 获取<p>涂抹擦除的mask文件输入信息</p>
 * @method void setMaskInfo(MediaInputInfo $MaskInfo) 设置<p>涂抹擦除的mask文件输入信息</p>
 * @method string getModel() 获取<p>不同擦除能力的模型档位，可选值：</p><p>枚举值：</p><p>erase-lite： 偏向擦除速度和性价比<br>erase-flash： 偏向擦除效果</p>
 * @method void setModel(string $Model) 设置<p>不同擦除能力的模型档位，可选值：</p><p>枚举值：</p><p>erase-lite： 偏向擦除速度和性价比<br>erase-flash： 偏向擦除效果</p>
 * @method string getErasePrompt() 获取<p>当需要进行场景化自动擦除，设定需要擦除的对象。</p>
 * @method void setErasePrompt(string $ErasePrompt) 设置<p>当需要进行场景化自动擦除，设定需要擦除的对象。</p>
 */
class ImageEraseObjectConfig extends AbstractModel
{
    /**
     * @var string <p>能力配置开关，可选值：</p><p>ON：开启；<br>OFF：关闭。<br>默认值：ON。</p>
     */
    public $Switch;

    /**
     * @var MediaInputInfo <p>涂抹擦除的mask文件输入信息</p>
     */
    public $MaskInfo;

    /**
     * @var string <p>不同擦除能力的模型档位，可选值：</p><p>枚举值：</p><p>erase-lite： 偏向擦除速度和性价比<br>erase-flash： 偏向擦除效果</p>
     */
    public $Model;

    /**
     * @var string <p>当需要进行场景化自动擦除，设定需要擦除的对象。</p>
     */
    public $ErasePrompt;

    /**
     * @param string $Switch <p>能力配置开关，可选值：</p><p>ON：开启；<br>OFF：关闭。<br>默认值：ON。</p>
     * @param MediaInputInfo $MaskInfo <p>涂抹擦除的mask文件输入信息</p>
     * @param string $Model <p>不同擦除能力的模型档位，可选值：</p><p>枚举值：</p><p>erase-lite： 偏向擦除速度和性价比<br>erase-flash： 偏向擦除效果</p>
     * @param string $ErasePrompt <p>当需要进行场景化自动擦除，设定需要擦除的对象。</p>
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
        if (array_key_exists("Switch",$param) and $param["Switch"] !== null) {
            $this->Switch = $param["Switch"];
        }

        if (array_key_exists("MaskInfo",$param) and $param["MaskInfo"] !== null) {
            $this->MaskInfo = new MediaInputInfo();
            $this->MaskInfo->deserialize($param["MaskInfo"]);
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("ErasePrompt",$param) and $param["ErasePrompt"] !== null) {
            $this->ErasePrompt = $param["ErasePrompt"];
        }
    }
}
