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
 * 超分配置
 *
 * @method string getSwitch() 获取<p>能力配置开关，可选值：</p><li>ON：开启；</li><li>OFF：关闭。</li>默认值：ON。
 * @method void setSwitch(string $Switch) 设置<p>能力配置开关，可选值：</p><li>ON：开启；</li><li>OFF：关闭。</li>默认值：ON。
 * @method string getType() 获取<p>高级超分类型。</p><p>枚举值：</p><ul><li>standard： 通用超分</li><li>super： 高级超分super版</li><li>ultra： 高级超分ultra版</li><li>fidelity： 高级超分fidelity版</li><li>fidelity_v2： 高级超分fidelity_v2版</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(string $Type) 设置<p>高级超分类型。</p><p>枚举值：</p><ul><li>standard： 通用超分</li><li>super： 高级超分super版</li><li>ultra： 高级超分ultra版</li><li>fidelity： 高级超分fidelity版</li><li>fidelity_v2： 高级超分fidelity_v2版</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMode() 获取<p>输出图片模式，默认percent。</p><li> aspect: 超分至指定宽高的较大矩形。</li><li> fixed: 超分至固定宽高，强制缩放。</li><li> percent: 超分倍率，可以为小数。</li>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMode(string $Mode) 设置<p>输出图片模式，默认percent。</p><li> aspect: 超分至指定宽高的较大矩形。</li><li> fixed: 超分至固定宽高，强制缩放。</li><li> percent: 超分倍率，可以为小数。</li>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getPercent() 获取<p>超分倍率，可以为小数。<br>注意：当Mode等于percent时使用。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPercent(float $Percent) 设置<p>超分倍率，可以为小数。<br>注意：当Mode等于percent时使用。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getWidth() 获取<p>目标图片宽度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWidth(integer $Width) 设置<p>目标图片宽度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getHeight() 获取<p>目标图片高度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHeight(integer $Height) 设置<p>目标图片高度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getLongSide() 获取<p>目标图片长边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLongSide(integer $LongSide) 设置<p>目标图片长边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getShortSide() 获取<p>目标图片短边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setShortSide(integer $ShortSide) 设置<p>目标图片短边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AdvancedSuperResolutionConfig extends AbstractModel
{
    /**
     * @var string <p>能力配置开关，可选值：</p><li>ON：开启；</li><li>OFF：关闭。</li>默认值：ON。
     */
    public $Switch;

    /**
     * @var string <p>高级超分类型。</p><p>枚举值：</p><ul><li>standard： 通用超分</li><li>super： 高级超分super版</li><li>ultra： 高级超分ultra版</li><li>fidelity： 高级超分fidelity版</li><li>fidelity_v2： 高级超分fidelity_v2版</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var string <p>输出图片模式，默认percent。</p><li> aspect: 超分至指定宽高的较大矩形。</li><li> fixed: 超分至固定宽高，强制缩放。</li><li> percent: 超分倍率，可以为小数。</li>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Mode;

    /**
     * @var float <p>超分倍率，可以为小数。<br>注意：当Mode等于percent时使用。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Percent;

    /**
     * @var integer <p>目标图片宽度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Width;

    /**
     * @var integer <p>目标图片高度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Height;

    /**
     * @var integer <p>目标图片长边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LongSide;

    /**
     * @var integer <p>目标图片短边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ShortSide;

    /**
     * @param string $Switch <p>能力配置开关，可选值：</p><li>ON：开启；</li><li>OFF：关闭。</li>默认值：ON。
     * @param string $Type <p>高级超分类型。</p><p>枚举值：</p><ul><li>standard： 通用超分</li><li>super： 高级超分super版</li><li>ultra： 高级超分ultra版</li><li>fidelity： 高级超分fidelity版</li><li>fidelity_v2： 高级超分fidelity_v2版</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Mode <p>输出图片模式，默认percent。</p><li> aspect: 超分至指定宽高的较大矩形。</li><li> fixed: 超分至固定宽高，强制缩放。</li><li> percent: 超分倍率，可以为小数。</li>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Percent <p>超分倍率，可以为小数。<br>注意：当Mode等于percent时使用。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Width <p>目标图片宽度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Height <p>目标图片高度，不能超过4096。<br>注意：当Mode等于aspect或fixed时，优先使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $LongSide <p>目标图片长边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ShortSide <p>目标图片短边长度，不能超过4096。<br>注意：当Mode等于aspect或fixed，且未配置Width和Height字段时使用此配置。</p>
注意：此字段可能返回 null，表示取不到有效值。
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Percent",$param) and $param["Percent"] !== null) {
            $this->Percent = $param["Percent"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }

        if (array_key_exists("Height",$param) and $param["Height"] !== null) {
            $this->Height = $param["Height"];
        }

        if (array_key_exists("LongSide",$param) and $param["LongSide"] !== null) {
            $this->LongSide = $param["LongSide"];
        }

        if (array_key_exists("ShortSide",$param) and $param["ShortSide"] !== null) {
            $this->ShortSide = $param["ShortSide"];
        }
    }
}
