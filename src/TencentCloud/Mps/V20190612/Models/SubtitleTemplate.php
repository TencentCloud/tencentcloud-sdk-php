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
 * 字幕流配置参数。
 *
 * @method string getPath() 获取<p>要压制到视频中的字幕文件地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPath(string $Path) 设置<p>要压制到视频中的字幕文件地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getStreamIndex() 获取<p>指定要压制到视频中的字幕轨道，Streamindex的取值从0开始，0表示使用源视频中的第一条字幕轨。如果指定了Path，则优先使用Path。Path 和 StreamIndex 至少指定一个。</p><ul><li>注意：StreamIndex必须与源文件中的字幕轨索引一致。例如，源文件中的字幕轨为stream#0:3，则StreamIndex应为3，否则可能导致任务处理失败。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStreamIndex(integer $StreamIndex) 设置<p>指定要压制到视频中的字幕轨道，Streamindex的取值从0开始，0表示使用源视频中的第一条字幕轨。如果指定了Path，则优先使用Path。Path 和 StreamIndex 至少指定一个。</p><ul><li>注意：StreamIndex必须与源文件中的字幕轨索引一致。例如，源文件中的字幕轨为stream#0:3，则StreamIndex应为3，否则可能导致任务处理失败。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method MediaInputInfo getSubtitleFileInput() 获取<p>要压制到视频中的字幕文件的输入信息，目前仅支持存储在COS的字幕文件</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubtitleFileInput(MediaInputInfo $SubtitleFileInput) 设置<p>要压制到视频中的字幕文件的输入信息，目前仅支持存储在COS的字幕文件</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method MediaInputInfo getFontFileInput() 获取<p>压制字幕字体文件的输入信息，目前仅支持url和cos。都填时url优先于cos。填了FontFileInput时FontFileInput优先于FontType</p>
 * @method void setFontFileInput(MediaInputInfo $FontFileInput) 设置<p>压制字幕字体文件的输入信息，目前仅支持url和cos。都填时url优先于cos。填了FontFileInput时FontFileInput优先于FontType</p>
 * @method string getFontType() 获取<p>字体类型，支持：</p><li>hei.ttf：黑体</li><li>song.ttf：宋体</li><li>kai.ttf（推荐）或 simkai.ttf：楷体</li><li>msyh.ttf：微软雅黑</li><li>msyhbd.ttf：微软雅黑加粗</li><li>hkjgt.ttf：华康金刚体</li><li>dhttx.ttf：典黑体特细</li><li>xqgdzt.ttf：喜鹊古字典体</li><li>qpcyt.ttf：巧拼超圆体</li><li>arial.ttf：仅支持英文</li><li>dinalternate.ttf：DIN Alternate Bold</li><li>helveticalt.ttf：Helvetica</li><li>helveticains.ttf：Helvetica Inserat</li><li>trajanpro.ttf：TrajanPro-Bold</li><li>korean.ttf：韩语</li><li>japanese.ttf：日语</li><li>thai.ttf：泰语</li><li>roboto.ttf：Roboto</li><li>notosans.ttf：NotoSans</li><li>notosansthai.ttf：泰语NotoSansThai</li><li>sarabun.ttf：泰语Sarabun</li><li>kanit.ttf：泰语Kanit</li><li>charmonman.ttf：泰语Charmonman</li><li>notonaskharabic.ttf：阿拉伯语NotoNaskhArabic</li><li>notosansdevanagari.ttf：印度语NotoSansDevanagari</li><li>notosanstc.ttf：粤语思源黑体NotoSansTC</li><li>notosanskr.ttf：韩语NotoSansKR</li><li>gothica1.ttf：韩语GothicA1</li><li>nanummyeongjo.ttf：韩语NanumMyeongjo</li><li>notosansjp.ttf：日语NotoSansJP</li><li>notoserifjp.ttf：日语NotoSerifJP</li><li>shipporimincho.ttf：日语ShipporiMincho</li>默认：hei.ttf 黑体。<br>注意：<li>楷体推荐使用kai.ttf</li><li>填了FontFileInput时FontFileInput优先</li>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFontType(string $FontType) 设置<p>字体类型，支持：</p><li>hei.ttf：黑体</li><li>song.ttf：宋体</li><li>kai.ttf（推荐）或 simkai.ttf：楷体</li><li>msyh.ttf：微软雅黑</li><li>msyhbd.ttf：微软雅黑加粗</li><li>hkjgt.ttf：华康金刚体</li><li>dhttx.ttf：典黑体特细</li><li>xqgdzt.ttf：喜鹊古字典体</li><li>qpcyt.ttf：巧拼超圆体</li><li>arial.ttf：仅支持英文</li><li>dinalternate.ttf：DIN Alternate Bold</li><li>helveticalt.ttf：Helvetica</li><li>helveticains.ttf：Helvetica Inserat</li><li>trajanpro.ttf：TrajanPro-Bold</li><li>korean.ttf：韩语</li><li>japanese.ttf：日语</li><li>thai.ttf：泰语</li><li>roboto.ttf：Roboto</li><li>notosans.ttf：NotoSans</li><li>notosansthai.ttf：泰语NotoSansThai</li><li>sarabun.ttf：泰语Sarabun</li><li>kanit.ttf：泰语Kanit</li><li>charmonman.ttf：泰语Charmonman</li><li>notonaskharabic.ttf：阿拉伯语NotoNaskhArabic</li><li>notosansdevanagari.ttf：印度语NotoSansDevanagari</li><li>notosanstc.ttf：粤语思源黑体NotoSansTC</li><li>notosanskr.ttf：韩语NotoSansKR</li><li>gothica1.ttf：韩语GothicA1</li><li>nanummyeongjo.ttf：韩语NanumMyeongjo</li><li>notosansjp.ttf：日语NotoSansJP</li><li>notoserifjp.ttf：日语NotoSerifJP</li><li>shipporimincho.ttf：日语ShipporiMincho</li>默认：hei.ttf 黑体。<br>注意：<li>楷体推荐使用kai.ttf</li><li>填了FontFileInput时FontFileInput优先</li>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFontSize() 获取<p>字体大小，不指定则以字幕文件中为准。支持像素和百分比格式：- 像素：Npx，N范围：(0,4096]。- 百分比：N%，N范围：(0,100]；例如10%表示字幕字体大小=10%*源视频高度。不填且字幕文件无设置时，默认源视频高度的5%。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFontSize(string $FontSize) 设置<p>字体大小，不指定则以字幕文件中为准。支持像素和百分比格式：- 像素：Npx，N范围：(0,4096]。- 百分比：N%，N范围：(0,100]；例如10%表示字幕字体大小=10%*源视频高度。不填且字幕文件无设置时，默认源视频高度的5%。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFontColor() 获取<p>字体颜色，格式：0xRRGGBB，默认值：0xFFFFFF（白色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFontColor(string $FontColor) 设置<p>字体颜色，格式：0xRRGGBB，默认值：0xFFFFFF（白色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getFontAlpha() 获取<p>文字透明度，取值范围：(0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：1。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFontAlpha(float $FontAlpha) 设置<p>文字透明度，取值范围：(0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：1。
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getYPos() 获取<p>字幕y轴坐标位置，指定此参数会忽略字幕文件自带坐标；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕y坐标=10%<em>源视频高度。默认值：源视频高度</em>4%。注意：坐标轴原点在源视频中轴线底部，字幕基准点在字幕中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setYPos(string $YPos) 设置<p>字幕y轴坐标位置，指定此参数会忽略字幕文件自带坐标；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕y坐标=10%<em>源视频高度。默认值：源视频高度</em>4%。注意：坐标轴原点在源视频中轴线底部，字幕基准点在字幕中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBoardY() 获取<p>字幕背景底板的y轴坐标位置；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕背景底板y坐标=10%*源视频高度。不传表示不开启字幕背景底板。注意：坐标轴原点位于源视频的中轴线底部，字幕背景底板的基准点在其中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBoardY(string $BoardY) 设置<p>字幕背景底板的y轴坐标位置；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕背景底板y坐标=10%*源视频高度。不传表示不开启字幕背景底板。注意：坐标轴原点位于源视频的中轴线底部，字幕背景底板的基准点在其中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBoardWidth() 获取<p>底板的宽度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认源视频宽像素的90%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBoardWidth(integer $BoardWidth) 设置<p>底板的宽度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认源视频宽像素的90%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBoardHeight() 获取<p>底板的高度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认为源视频高像素的15%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBoardHeight(integer $BoardHeight) 设置<p>底板的高度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认为源视频高像素的15%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBoardColor() 获取<p>底板颜色。格式：0xRRGGBB，<br>默认值：0x000000（黑色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBoardColor(string $BoardColor) 设置<p>底板颜色。格式：0xRRGGBB，<br>默认值：0x000000（黑色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getBoardAlpha() 获取<p>字幕背景板透明度，取值范围：[0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：0.8。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBoardAlpha(float $BoardAlpha) 设置<p>字幕背景板透明度，取值范围：[0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：0.8。
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getOutlineWidth() 获取<p>描边宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认源视频高度的0.3%。</li></ul>
 * @method void setOutlineWidth(float $OutlineWidth) 设置<p>描边宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认源视频高度的0.3%。</li></ul>
 * @method string getOutlineColor() 获取<p>描边颜色。6位16进制RGB。不填默认黑色。</p>
 * @method void setOutlineColor(string $OutlineColor) 设置<p>描边颜色。6位16进制RGB。不填默认黑色。</p>
 * @method float getOutlineAlpha() 获取<p>描边透明度。(0，1] 正浮点数。不填默认1，完全不透明</p>
 * @method void setOutlineAlpha(float $OutlineAlpha) 设置<p>描边透明度。(0，1] 正浮点数。不填默认1，完全不透明</p>
 * @method float getShadowWidth() 获取<p>阴影宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认无阴影。</li></ul>
 * @method void setShadowWidth(float $ShadowWidth) 设置<p>阴影宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认无阴影。</li></ul>
 * @method string getShadowColor() 获取<p>阴影颜色。6位16进制RGB。不填默认黑色（有设置阴影的情况下）</p>
 * @method void setShadowColor(string $ShadowColor) 设置<p>阴影颜色。6位16进制RGB。不填默认黑色（有设置阴影的情况下）</p>
 * @method float getShadowAlpha() 获取<p>阴影透明度。(0，1] 正浮点数。不填默认1，完全不透明（有设置阴影的情况下）</p>
 * @method void setShadowAlpha(float $ShadowAlpha) 设置<p>阴影透明度。(0，1] 正浮点数。不填默认1，完全不透明（有设置阴影的情况下）</p>
 * @method integer getLineSpacing() 获取<p>行间距。正整数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。不填默认0。</li></ul>
 * @method void setLineSpacing(integer $LineSpacing) 设置<p>行间距。正整数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。不填默认0。</li></ul>
 * @method string getAlignment() 获取<p>对齐方式，取值：top: 顶部对齐，字幕顶部按位置固定，底部随行数变化。bottom: 底部对齐，字幕底部按位置固定，顶部随行数变化。不填默认底部对齐。</p>
 * @method void setAlignment(string $Alignment) 设置<p>对齐方式，取值：top: 顶部对齐，字幕顶部按位置固定，底部随行数变化。bottom: 底部对齐，字幕底部按位置固定，顶部随行数变化。不填默认底部对齐。</p>
 * @method integer getBoardWidthUnit() 获取<p>默认0。为1时BoardWidth代表百分之几，以视频宽为基准</p>
 * @method void setBoardWidthUnit(integer $BoardWidthUnit) 设置<p>默认0。为1时BoardWidth代表百分之几，以视频宽为基准</p>
 * @method integer getBoardHeightUnit() 获取<p>默认0。为1时BoardHeight代表百分之几，以视频高为基准</p>
 * @method void setBoardHeightUnit(integer $BoardHeightUnit) 设置<p>默认0。为1时BoardHeight代表百分之几，以视频高为基准</p>
 * @method integer getOutlineWidthUnit() 获取<p>默认0。为1时OutlineWidth代表百分之几，以视频高为基准</p>
 * @method void setOutlineWidthUnit(integer $OutlineWidthUnit) 设置<p>默认0。为1时OutlineWidth代表百分之几，以视频高为基准</p>
 * @method integer getShadowWidthUnit() 获取<p>默认0。为1时ShadowWidth代表百分之几，以视频高为基准</p>
 * @method void setShadowWidthUnit(integer $ShadowWidthUnit) 设置<p>默认0。为1时ShadowWidth代表百分之几，以视频高为基准</p>
 * @method integer getLineSpacingUnit() 获取<p>默认0。为1时LineSpacing代表百分之几，以视频高为基准</p>
 * @method void setLineSpacingUnit(integer $LineSpacingUnit) 设置<p>默认0。为1时LineSpacing代表百分之几，以视频高为基准</p>
 */
class SubtitleTemplate extends AbstractModel
{
    /**
     * @var string <p>要压制到视频中的字幕文件地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Path;

    /**
     * @var integer <p>指定要压制到视频中的字幕轨道，Streamindex的取值从0开始，0表示使用源视频中的第一条字幕轨。如果指定了Path，则优先使用Path。Path 和 StreamIndex 至少指定一个。</p><ul><li>注意：StreamIndex必须与源文件中的字幕轨索引一致。例如，源文件中的字幕轨为stream#0:3，则StreamIndex应为3，否则可能导致任务处理失败。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StreamIndex;

    /**
     * @var MediaInputInfo <p>要压制到视频中的字幕文件的输入信息，目前仅支持存储在COS的字幕文件</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubtitleFileInput;

    /**
     * @var MediaInputInfo <p>压制字幕字体文件的输入信息，目前仅支持url和cos。都填时url优先于cos。填了FontFileInput时FontFileInput优先于FontType</p>
     */
    public $FontFileInput;

    /**
     * @var string <p>字体类型，支持：</p><li>hei.ttf：黑体</li><li>song.ttf：宋体</li><li>kai.ttf（推荐）或 simkai.ttf：楷体</li><li>msyh.ttf：微软雅黑</li><li>msyhbd.ttf：微软雅黑加粗</li><li>hkjgt.ttf：华康金刚体</li><li>dhttx.ttf：典黑体特细</li><li>xqgdzt.ttf：喜鹊古字典体</li><li>qpcyt.ttf：巧拼超圆体</li><li>arial.ttf：仅支持英文</li><li>dinalternate.ttf：DIN Alternate Bold</li><li>helveticalt.ttf：Helvetica</li><li>helveticains.ttf：Helvetica Inserat</li><li>trajanpro.ttf：TrajanPro-Bold</li><li>korean.ttf：韩语</li><li>japanese.ttf：日语</li><li>thai.ttf：泰语</li><li>roboto.ttf：Roboto</li><li>notosans.ttf：NotoSans</li><li>notosansthai.ttf：泰语NotoSansThai</li><li>sarabun.ttf：泰语Sarabun</li><li>kanit.ttf：泰语Kanit</li><li>charmonman.ttf：泰语Charmonman</li><li>notonaskharabic.ttf：阿拉伯语NotoNaskhArabic</li><li>notosansdevanagari.ttf：印度语NotoSansDevanagari</li><li>notosanstc.ttf：粤语思源黑体NotoSansTC</li><li>notosanskr.ttf：韩语NotoSansKR</li><li>gothica1.ttf：韩语GothicA1</li><li>nanummyeongjo.ttf：韩语NanumMyeongjo</li><li>notosansjp.ttf：日语NotoSansJP</li><li>notoserifjp.ttf：日语NotoSerifJP</li><li>shipporimincho.ttf：日语ShipporiMincho</li>默认：hei.ttf 黑体。<br>注意：<li>楷体推荐使用kai.ttf</li><li>填了FontFileInput时FontFileInput优先</li>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FontType;

    /**
     * @var string <p>字体大小，不指定则以字幕文件中为准。支持像素和百分比格式：- 像素：Npx，N范围：(0,4096]。- 百分比：N%，N范围：(0,100]；例如10%表示字幕字体大小=10%*源视频高度。不填且字幕文件无设置时，默认源视频高度的5%。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FontSize;

    /**
     * @var string <p>字体颜色，格式：0xRRGGBB，默认值：0xFFFFFF（白色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FontColor;

    /**
     * @var float <p>文字透明度，取值范围：(0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：1。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FontAlpha;

    /**
     * @var string <p>字幕y轴坐标位置，指定此参数会忽略字幕文件自带坐标；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕y坐标=10%<em>源视频高度。默认值：源视频高度</em>4%。注意：坐标轴原点在源视频中轴线底部，字幕基准点在字幕中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $YPos;

    /**
     * @var string <p>字幕背景底板的y轴坐标位置；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕背景底板y坐标=10%*源视频高度。不传表示不开启字幕背景底板。注意：坐标轴原点位于源视频的中轴线底部，字幕背景底板的基准点在其中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BoardY;

    /**
     * @var integer <p>底板的宽度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认源视频宽像素的90%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BoardWidth;

    /**
     * @var integer <p>底板的高度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认为源视频高像素的15%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BoardHeight;

    /**
     * @var string <p>底板颜色。格式：0xRRGGBB，<br>默认值：0x000000（黑色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BoardColor;

    /**
     * @var float <p>字幕背景板透明度，取值范围：[0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：0.8。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BoardAlpha;

    /**
     * @var float <p>描边宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认源视频高度的0.3%。</li></ul>
     */
    public $OutlineWidth;

    /**
     * @var string <p>描边颜色。6位16进制RGB。不填默认黑色。</p>
     */
    public $OutlineColor;

    /**
     * @var float <p>描边透明度。(0，1] 正浮点数。不填默认1，完全不透明</p>
     */
    public $OutlineAlpha;

    /**
     * @var float <p>阴影宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认无阴影。</li></ul>
     */
    public $ShadowWidth;

    /**
     * @var string <p>阴影颜色。6位16进制RGB。不填默认黑色（有设置阴影的情况下）</p>
     */
    public $ShadowColor;

    /**
     * @var float <p>阴影透明度。(0，1] 正浮点数。不填默认1，完全不透明（有设置阴影的情况下）</p>
     */
    public $ShadowAlpha;

    /**
     * @var integer <p>行间距。正整数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。不填默认0。</li></ul>
     */
    public $LineSpacing;

    /**
     * @var string <p>对齐方式，取值：top: 顶部对齐，字幕顶部按位置固定，底部随行数变化。bottom: 底部对齐，字幕底部按位置固定，顶部随行数变化。不填默认底部对齐。</p>
     */
    public $Alignment;

    /**
     * @var integer <p>默认0。为1时BoardWidth代表百分之几，以视频宽为基准</p>
     */
    public $BoardWidthUnit;

    /**
     * @var integer <p>默认0。为1时BoardHeight代表百分之几，以视频高为基准</p>
     */
    public $BoardHeightUnit;

    /**
     * @var integer <p>默认0。为1时OutlineWidth代表百分之几，以视频高为基准</p>
     */
    public $OutlineWidthUnit;

    /**
     * @var integer <p>默认0。为1时ShadowWidth代表百分之几，以视频高为基准</p>
     */
    public $ShadowWidthUnit;

    /**
     * @var integer <p>默认0。为1时LineSpacing代表百分之几，以视频高为基准</p>
     */
    public $LineSpacingUnit;

    /**
     * @param string $Path <p>要压制到视频中的字幕文件地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $StreamIndex <p>指定要压制到视频中的字幕轨道，Streamindex的取值从0开始，0表示使用源视频中的第一条字幕轨。如果指定了Path，则优先使用Path。Path 和 StreamIndex 至少指定一个。</p><ul><li>注意：StreamIndex必须与源文件中的字幕轨索引一致。例如，源文件中的字幕轨为stream#0:3，则StreamIndex应为3，否则可能导致任务处理失败。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param MediaInputInfo $SubtitleFileInput <p>要压制到视频中的字幕文件的输入信息，目前仅支持存储在COS的字幕文件</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param MediaInputInfo $FontFileInput <p>压制字幕字体文件的输入信息，目前仅支持url和cos。都填时url优先于cos。填了FontFileInput时FontFileInput优先于FontType</p>
     * @param string $FontType <p>字体类型，支持：</p><li>hei.ttf：黑体</li><li>song.ttf：宋体</li><li>kai.ttf（推荐）或 simkai.ttf：楷体</li><li>msyh.ttf：微软雅黑</li><li>msyhbd.ttf：微软雅黑加粗</li><li>hkjgt.ttf：华康金刚体</li><li>dhttx.ttf：典黑体特细</li><li>xqgdzt.ttf：喜鹊古字典体</li><li>qpcyt.ttf：巧拼超圆体</li><li>arial.ttf：仅支持英文</li><li>dinalternate.ttf：DIN Alternate Bold</li><li>helveticalt.ttf：Helvetica</li><li>helveticains.ttf：Helvetica Inserat</li><li>trajanpro.ttf：TrajanPro-Bold</li><li>korean.ttf：韩语</li><li>japanese.ttf：日语</li><li>thai.ttf：泰语</li><li>roboto.ttf：Roboto</li><li>notosans.ttf：NotoSans</li><li>notosansthai.ttf：泰语NotoSansThai</li><li>sarabun.ttf：泰语Sarabun</li><li>kanit.ttf：泰语Kanit</li><li>charmonman.ttf：泰语Charmonman</li><li>notonaskharabic.ttf：阿拉伯语NotoNaskhArabic</li><li>notosansdevanagari.ttf：印度语NotoSansDevanagari</li><li>notosanstc.ttf：粤语思源黑体NotoSansTC</li><li>notosanskr.ttf：韩语NotoSansKR</li><li>gothica1.ttf：韩语GothicA1</li><li>nanummyeongjo.ttf：韩语NanumMyeongjo</li><li>notosansjp.ttf：日语NotoSansJP</li><li>notoserifjp.ttf：日语NotoSerifJP</li><li>shipporimincho.ttf：日语ShipporiMincho</li>默认：hei.ttf 黑体。<br>注意：<li>楷体推荐使用kai.ttf</li><li>填了FontFileInput时FontFileInput优先</li>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FontSize <p>字体大小，不指定则以字幕文件中为准。支持像素和百分比格式：- 像素：Npx，N范围：(0,4096]。- 百分比：N%，N范围：(0,100]；例如10%表示字幕字体大小=10%*源视频高度。不填且字幕文件无设置时，默认源视频高度的5%。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FontColor <p>字体颜色，格式：0xRRGGBB，默认值：0xFFFFFF（白色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $FontAlpha <p>文字透明度，取值范围：(0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：1。
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $YPos <p>字幕y轴坐标位置，指定此参数会忽略字幕文件自带坐标；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕y坐标=10%<em>源视频高度。默认值：源视频高度</em>4%。注意：坐标轴原点在源视频中轴线底部，字幕基准点在字幕中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BoardY <p>字幕背景底板的y轴坐标位置；支持像素和百分比格式：- 像素：Npx，N范围：[0,4096]。- 百分比：N%，N范围：[0,100]；例如10%表示字幕背景底板y坐标=10%*源视频高度。不传表示不开启字幕背景底板。注意：坐标轴原点位于源视频的中轴线底部，字幕背景底板的基准点在其中轴线底部，参考下图：<img src="https://ie-mps-1258344699.cos.ap-nanjing.tencentcos.cn/common/cloud/mps-demo/102_ai_subtitle/subtitle_style.png" alt="image"></p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BoardWidth <p>底板的宽度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认源视频宽像素的90%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BoardHeight <p>底板的高度，正整数。</p><ul><li>代表像素时，取值范围：[0,4096]。</li><li>代表百分数时，[0, 100]。<br>开启底板且不填此值时，默认为源视频高像素的15%。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BoardColor <p>底板颜色。格式：0xRRGGBB，<br>默认值：0x000000（黑色）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $BoardAlpha <p>字幕背景板透明度，取值范围：[0, 1]</p><li>0：完全透明</li><li>1：完全不透明</li>默认值：0.8。
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $OutlineWidth <p>描边宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认源视频高度的0.3%。</li></ul>
     * @param string $OutlineColor <p>描边颜色。6位16进制RGB。不填默认黑色。</p>
     * @param float $OutlineAlpha <p>描边透明度。(0，1] 正浮点数。不填默认1，完全不透明</p>
     * @param float $ShadowWidth <p>阴影宽度。浮点数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。<br>不填默认无阴影。</li></ul>
     * @param string $ShadowColor <p>阴影颜色。6位16进制RGB。不填默认黑色（有设置阴影的情况下）</p>
     * @param float $ShadowAlpha <p>阴影透明度。(0，1] 正浮点数。不填默认1，完全不透明（有设置阴影的情况下）</p>
     * @param integer $LineSpacing <p>行间距。正整数。</p><ul><li>代表像素值时， [0, 1000]。</li><li>代表百分数时，[0, 100]。不填默认0。</li></ul>
     * @param string $Alignment <p>对齐方式，取值：top: 顶部对齐，字幕顶部按位置固定，底部随行数变化。bottom: 底部对齐，字幕底部按位置固定，顶部随行数变化。不填默认底部对齐。</p>
     * @param integer $BoardWidthUnit <p>默认0。为1时BoardWidth代表百分之几，以视频宽为基准</p>
     * @param integer $BoardHeightUnit <p>默认0。为1时BoardHeight代表百分之几，以视频高为基准</p>
     * @param integer $OutlineWidthUnit <p>默认0。为1时OutlineWidth代表百分之几，以视频高为基准</p>
     * @param integer $ShadowWidthUnit <p>默认0。为1时ShadowWidth代表百分之几，以视频高为基准</p>
     * @param integer $LineSpacingUnit <p>默认0。为1时LineSpacing代表百分之几，以视频高为基准</p>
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
        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("StreamIndex",$param) and $param["StreamIndex"] !== null) {
            $this->StreamIndex = $param["StreamIndex"];
        }

        if (array_key_exists("SubtitleFileInput",$param) and $param["SubtitleFileInput"] !== null) {
            $this->SubtitleFileInput = new MediaInputInfo();
            $this->SubtitleFileInput->deserialize($param["SubtitleFileInput"]);
        }

        if (array_key_exists("FontFileInput",$param) and $param["FontFileInput"] !== null) {
            $this->FontFileInput = new MediaInputInfo();
            $this->FontFileInput->deserialize($param["FontFileInput"]);
        }

        if (array_key_exists("FontType",$param) and $param["FontType"] !== null) {
            $this->FontType = $param["FontType"];
        }

        if (array_key_exists("FontSize",$param) and $param["FontSize"] !== null) {
            $this->FontSize = $param["FontSize"];
        }

        if (array_key_exists("FontColor",$param) and $param["FontColor"] !== null) {
            $this->FontColor = $param["FontColor"];
        }

        if (array_key_exists("FontAlpha",$param) and $param["FontAlpha"] !== null) {
            $this->FontAlpha = $param["FontAlpha"];
        }

        if (array_key_exists("YPos",$param) and $param["YPos"] !== null) {
            $this->YPos = $param["YPos"];
        }

        if (array_key_exists("BoardY",$param) and $param["BoardY"] !== null) {
            $this->BoardY = $param["BoardY"];
        }

        if (array_key_exists("BoardWidth",$param) and $param["BoardWidth"] !== null) {
            $this->BoardWidth = $param["BoardWidth"];
        }

        if (array_key_exists("BoardHeight",$param) and $param["BoardHeight"] !== null) {
            $this->BoardHeight = $param["BoardHeight"];
        }

        if (array_key_exists("BoardColor",$param) and $param["BoardColor"] !== null) {
            $this->BoardColor = $param["BoardColor"];
        }

        if (array_key_exists("BoardAlpha",$param) and $param["BoardAlpha"] !== null) {
            $this->BoardAlpha = $param["BoardAlpha"];
        }

        if (array_key_exists("OutlineWidth",$param) and $param["OutlineWidth"] !== null) {
            $this->OutlineWidth = $param["OutlineWidth"];
        }

        if (array_key_exists("OutlineColor",$param) and $param["OutlineColor"] !== null) {
            $this->OutlineColor = $param["OutlineColor"];
        }

        if (array_key_exists("OutlineAlpha",$param) and $param["OutlineAlpha"] !== null) {
            $this->OutlineAlpha = $param["OutlineAlpha"];
        }

        if (array_key_exists("ShadowWidth",$param) and $param["ShadowWidth"] !== null) {
            $this->ShadowWidth = $param["ShadowWidth"];
        }

        if (array_key_exists("ShadowColor",$param) and $param["ShadowColor"] !== null) {
            $this->ShadowColor = $param["ShadowColor"];
        }

        if (array_key_exists("ShadowAlpha",$param) and $param["ShadowAlpha"] !== null) {
            $this->ShadowAlpha = $param["ShadowAlpha"];
        }

        if (array_key_exists("LineSpacing",$param) and $param["LineSpacing"] !== null) {
            $this->LineSpacing = $param["LineSpacing"];
        }

        if (array_key_exists("Alignment",$param) and $param["Alignment"] !== null) {
            $this->Alignment = $param["Alignment"];
        }

        if (array_key_exists("BoardWidthUnit",$param) and $param["BoardWidthUnit"] !== null) {
            $this->BoardWidthUnit = $param["BoardWidthUnit"];
        }

        if (array_key_exists("BoardHeightUnit",$param) and $param["BoardHeightUnit"] !== null) {
            $this->BoardHeightUnit = $param["BoardHeightUnit"];
        }

        if (array_key_exists("OutlineWidthUnit",$param) and $param["OutlineWidthUnit"] !== null) {
            $this->OutlineWidthUnit = $param["OutlineWidthUnit"];
        }

        if (array_key_exists("ShadowWidthUnit",$param) and $param["ShadowWidthUnit"] !== null) {
            $this->ShadowWidthUnit = $param["ShadowWidthUnit"];
        }

        if (array_key_exists("LineSpacingUnit",$param) and $param["LineSpacingUnit"] !== null) {
            $this->LineSpacingUnit = $param["LineSpacingUnit"];
        }
    }
}
