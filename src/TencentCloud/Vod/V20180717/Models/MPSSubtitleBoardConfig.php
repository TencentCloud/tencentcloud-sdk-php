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
 * MPS字幕压制模块背景配置
 *
 * @method integer getSubtitleBoardConfigSwitch() 获取<p>字幕压制模块背景配置开关，0关闭，1开启，默认0</p>
 * @method void setSubtitleBoardConfigSwitch(integer $SubtitleBoardConfigSwitch) 设置<p>字幕压制模块背景配置开关，0关闭，1开启，默认0</p>
 * @method integer getBoardX() 获取<p>字幕背景底板的x轴坐标位置，取值为整数，单位由 BoardXUnit 指定： - 当 BoardXUnit 为 0（默认，像素）时，取值即像素值，范围为 [-4096,4096]。 - 当 BoardXUnit 为 1（百分比）时，取值表示源视频宽度的百分比，范围为 [-100,100]，例如 10 表示字幕背景底板 x 坐标为源视频宽度的 10%。 默认值：0。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
 * @method void setBoardX(integer $BoardX) 设置<p>字幕背景底板的x轴坐标位置，取值为整数，单位由 BoardXUnit 指定： - 当 BoardXUnit 为 0（默认，像素）时，取值即像素值，范围为 [-4096,4096]。 - 当 BoardXUnit 为 1（百分比）时，取值表示源视频宽度的百分比，范围为 [-100,100]，例如 10 表示字幕背景底板 x 坐标为源视频宽度的 10%。 默认值：0。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
 * @method integer getBoardXUnit() 获取<p>BoardX单位, 0 像素，1百分比，默认为0，像素</p>
 * @method void setBoardXUnit(integer $BoardXUnit) 设置<p>BoardX单位, 0 像素，1百分比，默认为0，像素</p>
 * @method integer getBoardY() 获取<p>字幕背景底板的y轴坐标位置，取值为整数，单位由 BoardYUnit 指定： - 当 BoardYUnit 为 0（默认，像素）时，取值即像素值，范围为 [0,4096]。 - 当 BoardYUnit 为 1（百分比）时，取值表示源视频高度的百分比，范围为 [0,100]，例如 10 表示字幕背景底板 y 坐标为源视频高度的 10%。 不传表示不开启字幕背景底板。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
 * @method void setBoardY(integer $BoardY) 设置<p>字幕背景底板的y轴坐标位置，取值为整数，单位由 BoardYUnit 指定： - 当 BoardYUnit 为 0（默认，像素）时，取值即像素值，范围为 [0,4096]。 - 当 BoardYUnit 为 1（百分比）时，取值表示源视频高度的百分比，范围为 [0,100]，例如 10 表示字幕背景底板 y 坐标为源视频高度的 10%。 不传表示不开启字幕背景底板。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
 * @method integer getBoardYUnit() 获取<p>BoardY单位, 0 像素，1百分比，默认为0，像素</p>
 * @method void setBoardYUnit(integer $BoardYUnit) 设置<p>BoardY单位, 0 像素，1百分比，默认为0，像素</p>
 * @method integer getBoardWidth() 获取<p>底板的宽度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认源视频宽像素的90%。</p>
 * @method void setBoardWidth(integer $BoardWidth) 设置<p>底板的宽度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认源视频宽像素的90%。</p>
 * @method integer getBoardWidthUnit() 获取<p>底板的宽度单位，0 像素，1百分比，默认为0，像素</p>
 * @method void setBoardWidthUnit(integer $BoardWidthUnit) 设置<p>底板的宽度单位，0 像素，1百分比，默认为0，像素</p>
 * @method integer getBoardHeight() 获取<p>底板的高度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认为源视频高像素的15%。</p>
 * @method void setBoardHeight(integer $BoardHeight) 设置<p>底板的高度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认为源视频高像素的15%。</p>
 * @method integer getBoardHeightUnit() 获取<p>底板的高度单位，0 像素，1百分比，默认为0，像素</p>
 * @method void setBoardHeightUnit(integer $BoardHeightUnit) 设置<p>底板的高度单位，0 像素，1百分比，默认为0，像素</p>
 * @method string getBoardColor() 获取<p>底板颜色。格式：0xRRGGBB， 默认值：0x000000（黑色）。</p>
 * @method void setBoardColor(string $BoardColor) 设置<p>底板颜色。格式：0xRRGGBB， 默认值：0x000000（黑色）。</p>
 * @method float getBoardAlpha() 获取<p>字幕背景板透明度，取值范围：[0, 1] <li>0：完全透明</li> <li>1：完全不透明</li> 默认值：0.8。</p>
 * @method void setBoardAlpha(float $BoardAlpha) 设置<p>字幕背景板透明度，取值范围：[0, 1] <li>0：完全透明</li> <li>1：完全不透明</li> 默认值：0.8。</p>
 */
class MPSSubtitleBoardConfig extends AbstractModel
{
    /**
     * @var integer <p>字幕压制模块背景配置开关，0关闭，1开启，默认0</p>
     */
    public $SubtitleBoardConfigSwitch;

    /**
     * @var integer <p>字幕背景底板的x轴坐标位置，取值为整数，单位由 BoardXUnit 指定： - 当 BoardXUnit 为 0（默认，像素）时，取值即像素值，范围为 [-4096,4096]。 - 当 BoardXUnit 为 1（百分比）时，取值表示源视频宽度的百分比，范围为 [-100,100]，例如 10 表示字幕背景底板 x 坐标为源视频宽度的 10%。 默认值：0。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
     */
    public $BoardX;

    /**
     * @var integer <p>BoardX单位, 0 像素，1百分比，默认为0，像素</p>
     */
    public $BoardXUnit;

    /**
     * @var integer <p>字幕背景底板的y轴坐标位置，取值为整数，单位由 BoardYUnit 指定： - 当 BoardYUnit 为 0（默认，像素）时，取值即像素值，范围为 [0,4096]。 - 当 BoardYUnit 为 1（百分比）时，取值表示源视频高度的百分比，范围为 [0,100]，例如 10 表示字幕背景底板 y 坐标为源视频高度的 10%。 不传表示不开启字幕背景底板。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
     */
    public $BoardY;

    /**
     * @var integer <p>BoardY单位, 0 像素，1百分比，默认为0，像素</p>
     */
    public $BoardYUnit;

    /**
     * @var integer <p>底板的宽度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认源视频宽像素的90%。</p>
     */
    public $BoardWidth;

    /**
     * @var integer <p>底板的宽度单位，0 像素，1百分比，默认为0，像素</p>
     */
    public $BoardWidthUnit;

    /**
     * @var integer <p>底板的高度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认为源视频高像素的15%。</p>
     */
    public $BoardHeight;

    /**
     * @var integer <p>底板的高度单位，0 像素，1百分比，默认为0，像素</p>
     */
    public $BoardHeightUnit;

    /**
     * @var string <p>底板颜色。格式：0xRRGGBB， 默认值：0x000000（黑色）。</p>
     */
    public $BoardColor;

    /**
     * @var float <p>字幕背景板透明度，取值范围：[0, 1] <li>0：完全透明</li> <li>1：完全不透明</li> 默认值：0.8。</p>
     */
    public $BoardAlpha;

    /**
     * @param integer $SubtitleBoardConfigSwitch <p>字幕压制模块背景配置开关，0关闭，1开启，默认0</p>
     * @param integer $BoardX <p>字幕背景底板的x轴坐标位置，取值为整数，单位由 BoardXUnit 指定： - 当 BoardXUnit 为 0（默认，像素）时，取值即像素值，范围为 [-4096,4096]。 - 当 BoardXUnit 为 1（百分比）时，取值表示源视频宽度的百分比，范围为 [-100,100]，例如 10 表示字幕背景底板 x 坐标为源视频宽度的 10%。 默认值：0。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
     * @param integer $BoardXUnit <p>BoardX单位, 0 像素，1百分比，默认为0，像素</p>
     * @param integer $BoardY <p>字幕背景底板的y轴坐标位置，取值为整数，单位由 BoardYUnit 指定： - 当 BoardYUnit 为 0（默认，像素）时，取值即像素值，范围为 [0,4096]。 - 当 BoardYUnit 为 1（百分比）时，取值表示源视频高度的百分比，范围为 [0,100]，例如 10 表示字幕背景底板 y 坐标为源视频高度的 10%。 不传表示不开启字幕背景底板。 注意：坐标轴原点位于源视频的中轴线底部，字幕底板的基准点在其中轴线底部，参考下图： <img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
     * @param integer $BoardYUnit <p>BoardY单位, 0 像素，1百分比，默认为0，像素</p>
     * @param integer $BoardWidth <p>底板的宽度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认源视频宽像素的90%。</p>
     * @param integer $BoardWidthUnit <p>底板的宽度单位，0 像素，1百分比，默认为0，像素</p>
     * @param integer $BoardHeight <p>底板的高度，正整数。 - 代表像素时，取值范围：[0,4096]。 - 代表百分数时，[0, 100]。 开启底板且不填此值时，默认为源视频高像素的15%。</p>
     * @param integer $BoardHeightUnit <p>底板的高度单位，0 像素，1百分比，默认为0，像素</p>
     * @param string $BoardColor <p>底板颜色。格式：0xRRGGBB， 默认值：0x000000（黑色）。</p>
     * @param float $BoardAlpha <p>字幕背景板透明度，取值范围：[0, 1] <li>0：完全透明</li> <li>1：完全不透明</li> 默认值：0.8。</p>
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
        if (array_key_exists("SubtitleBoardConfigSwitch",$param) and $param["SubtitleBoardConfigSwitch"] !== null) {
            $this->SubtitleBoardConfigSwitch = $param["SubtitleBoardConfigSwitch"];
        }

        if (array_key_exists("BoardX",$param) and $param["BoardX"] !== null) {
            $this->BoardX = $param["BoardX"];
        }

        if (array_key_exists("BoardXUnit",$param) and $param["BoardXUnit"] !== null) {
            $this->BoardXUnit = $param["BoardXUnit"];
        }

        if (array_key_exists("BoardY",$param) and $param["BoardY"] !== null) {
            $this->BoardY = $param["BoardY"];
        }

        if (array_key_exists("BoardYUnit",$param) and $param["BoardYUnit"] !== null) {
            $this->BoardYUnit = $param["BoardYUnit"];
        }

        if (array_key_exists("BoardWidth",$param) and $param["BoardWidth"] !== null) {
            $this->BoardWidth = $param["BoardWidth"];
        }

        if (array_key_exists("BoardWidthUnit",$param) and $param["BoardWidthUnit"] !== null) {
            $this->BoardWidthUnit = $param["BoardWidthUnit"];
        }

        if (array_key_exists("BoardHeight",$param) and $param["BoardHeight"] !== null) {
            $this->BoardHeight = $param["BoardHeight"];
        }

        if (array_key_exists("BoardHeightUnit",$param) and $param["BoardHeightUnit"] !== null) {
            $this->BoardHeightUnit = $param["BoardHeightUnit"];
        }

        if (array_key_exists("BoardColor",$param) and $param["BoardColor"] !== null) {
            $this->BoardColor = $param["BoardColor"];
        }

        if (array_key_exists("BoardAlpha",$param) and $param["BoardAlpha"] !== null) {
            $this->BoardAlpha = $param["BoardAlpha"];
        }
    }
}
