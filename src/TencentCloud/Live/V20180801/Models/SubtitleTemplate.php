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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 字幕模板。
 *
 * @method integer getTemplateId() 获取<p>模板 ID 。 CreateSubtitleTemplate 时，此参数不传。<br>ModifySubtitleTemplate 时，此参数必传。</p>
 * @method void setTemplateId(integer $TemplateId) 设置<p>模板 ID 。 CreateSubtitleTemplate 时，此参数不传。<br>ModifySubtitleTemplate 时，此参数必传。</p>
 * @method string getTemplateName() 获取<p>模板名称。 CreateSubtitleTemplate 必填。前缀必须为subtitle ，名称总长度为9-38字节。</p>
 * @method void setTemplateName(string $TemplateName) 设置<p>模板名称。 CreateSubtitleTemplate 必填。前缀必须为subtitle ，名称总长度为9-38字节。</p>
 * @method string getDescription() 获取<p>字幕描述信息。</p>
 * @method void setDescription(string $Description) 设置<p>字幕描述信息。</p>
 * @method string getFont() 获取<p>字体。</p>
 * @method void setFont(string $Font) 设置<p>字体。</p>
 * @method string getFontColor() 获取<p>字体颜色。</p>
 * @method void setFontColor(string $FontColor) 设置<p>字体颜色。</p>
 * @method integer getDisplayBackgroundBox() 获取<p>是否展示背景框。0：不展示；3：展示。</p>
 * @method void setDisplayBackgroundBox(integer $DisplayBackgroundBox) 设置<p>是否展示背景框。0：不展示；3：展示。</p>
 * @method integer getXPositionPercent() 获取<p>水平距离。</p>
 * @method void setXPositionPercent(integer $XPositionPercent) 设置<p>水平距离。</p>
 * @method integer getYPositionPercent() 获取<p>垂直距离。</p>
 * @method void setYPositionPercent(integer $YPositionPercent) 设置<p>垂直距离。</p>
 * @method integer getMaxLines() 获取<p>最大显示行数。</p>
 * @method void setMaxLines(integer $MaxLines) 设置<p>最大显示行数。</p>
 * @method integer getMaxWordsPerLine() 获取<p>每行最大字数。</p>
 * @method void setMaxWordsPerLine(integer $MaxWordsPerLine) 设置<p>每行最大字数。</p>
 * @method string getPreviewContent() 获取<p>预览内容。</p>
 * @method void setPreviewContent(string $PreviewContent) 设置<p>预览内容。</p>
 * @method integer getPreviewWindowWidth() 获取<p>预览窗口宽。</p>
 * @method void setPreviewWindowWidth(integer $PreviewWindowWidth) 设置<p>预览窗口宽。</p>
 * @method integer getPreviewWindowHeight() 获取<p>预览窗口高。</p>
 * @method void setPreviewWindowHeight(integer $PreviewWindowHeight) 设置<p>预览窗口高。</p>
 * @method integer getBackgroundBoxColor() 获取<p>背景框颜色。</p>
 * @method void setBackgroundBoxColor(integer $BackgroundBoxColor) 设置<p>背景框颜色。</p>
 * @method integer getBackgroundBoxAlpha() 获取<p>背景框不透明度：0表示完全透明，100表示完全不透明。</p>
 * @method void setBackgroundBoxAlpha(integer $BackgroundBoxAlpha) 设置<p>背景框不透明度：0表示完全透明，100表示完全不透明。</p>
 * @method string getSourceLanguage() 获取<p>音视频源的语言类型。<br>zh（中文）、en（英语）、ja（日语）、ko（韩语）。</p>
 * @method void setSourceLanguage(string $SourceLanguage) 设置<p>音视频源的语言类型。<br>zh（中文）、en（英语）、ja（日语）、ko（韩语）。</p>
 * @method array getTargetLanguage() 获取<p>目标语言。</p>
 * @method void setTargetLanguage(array $TargetLanguage) 设置<p>目标语言。</p>
 * @method integer getType() 获取<p>int</p><p>默认值：0</p><p>模式：0.字幕、1.字幕+同声传译。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(integer $Type) 设置<p>int</p><p>默认值：0</p><p>模式：0.字幕、1.字幕+同声传译。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTranslateSubtitleFont() 获取<p>翻译字幕字体。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTranslateSubtitleFont(string $TranslateSubtitleFont) 设置<p>翻译字幕字体。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTranslateSubtitleFontColor() 获取<p>翻译字体的颜色。</p>
 * @method void setTranslateSubtitleFontColor(integer $TranslateSubtitleFontColor) 设置<p>翻译字体的颜色。</p>
 * @method integer getDisplayMode() 获取<p>字幕展示效果。1:延时稳态展示; 2.实时动态展示。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDisplayMode(integer $DisplayMode) 设置<p>字幕展示效果。1:延时稳态展示; 2.实时动态展示。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getDelayTimeMS() 获取<p>字幕延迟展示时间,单位毫秒,只当display_mode为1时生效。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDelayTimeMS(integer $DelayTimeMS) 设置<p>字幕延迟展示时间,单位毫秒,只当display_mode为1时生效。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getHotWordsConfID() 获取<p>热词 ID 。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHotWordsConfID(integer $HotWordsConfID) 设置<p>热词 ID 。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTermBaseConfID() 获取<p>术语库id。</p>
 * @method void setTermBaseConfID(integer $TermBaseConfID) 设置<p>术语库id。</p>
 * @method integer getBackgroundType() 获取<p>字幕背景类型, 1:预置样式, 2:自定义上传。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBackgroundType(integer $BackgroundType) 设置<p>字幕背景类型, 1:预置样式, 2:自定义上传。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTextBoxWidthPercent() 获取<p>文本框的宽度占视频总宽度的百分比，范围是0-100。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTextBoxWidthPercent(integer $TextBoxWidthPercent) 设置<p>文本框的宽度占视频总宽度的百分比，范围是0-100。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBackgroudPicURL() 获取<p>背景图片的url，图片上传到cos后的地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBackgroudPicURL(string $BackgroudPicURL) 设置<p>背景图片的url，图片上传到cos后的地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBackgroundPicXPositionPercent() 获取<p>背景图片距 字幕内容最左侧的距离 占视频总宽度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBackgroundPicXPositionPercent(integer $BackgroundPicXPositionPercent) 设置<p>背景图片距 字幕内容最左侧的距离 占视频总宽度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBackgroundPicYPositionPercent() 获取<p>背景图片距 字幕内容最左上角的距离 占视频总高度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBackgroundPicYPositionPercent(integer $BackgroundPicYPositionPercent) 设置<p>背景图片距 字幕内容最左上角的距离 占视频总高度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBackgroundPicWidthPercent() 获取<p>背景图片的宽度占字幕总宽度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBackgroundPicWidthPercent(integer $BackgroundPicWidthPercent) 设置<p>背景图片的宽度占字幕总宽度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBackgroundPicHeightPercent() 获取<p>背景图片的高度占字幕总高度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBackgroundPicHeightPercent(integer $BackgroundPicHeightPercent) 设置<p>背景图片的高度占字幕总高度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTextBoxXPositionPercent() 获取<p>文本框与左侧的距离占视频总宽度的百分比，范围是0-10000</p>
 * @method void setTextBoxXPositionPercent(integer $TextBoxXPositionPercent) 设置<p>文本框与左侧的距离占视频总宽度的百分比，范围是0-10000</p>
 * @method integer getTextBoxYPositionPercent() 获取<p>文本框与底部的距离占视频总高度的百分比，范围是0-10000</p>
 * @method void setTextBoxYPositionPercent(integer $TextBoxYPositionPercent) 设置<p>文本框与底部的距离占视频总高度的百分比，范围是0-10000</p>
 * @method integer getAudioTranslationVoiceType() 获取<p>实时声译音色id,具体值需要参考腾讯云语音合成(TTS)服务支持的音色id列表。1代表同声的音色。</p>
 * @method void setAudioTranslationVoiceType(integer $AudioTranslationVoiceType) 设置<p>实时声译音色id,具体值需要参考腾讯云语音合成(TTS)服务支持的音色id列表。1代表同声的音色。</p>
 * @method integer getAuditConfId() 获取<p>绑定的审核模板id</p><p>默认值：0</p><p>默认为0，代表没有绑定审核模板</p>
 * @method void setAuditConfId(integer $AuditConfId) 设置<p>绑定的审核模板id</p><p>默认值：0</p><p>默认为0，代表没有绑定审核模板</p>
 * @method string getAudioTextBizType() 获取<p>绑定的审核模板的biztype</p>
 * @method void setAudioTextBizType(string $AudioTextBizType) 设置<p>绑定的审核模板的biztype</p>
 * @method string getMode() 获取<p>字幕模式</p><p>枚举值：</p><ul><li>hardsub： 压制字幕（硬字幕，默认）</li><li>softsub： 外挂字幕（HLS + WebVTT)</li></ul><p>默认值：hardsub</p>
 * @method void setMode(string $Mode) 设置<p>字幕模式</p><p>枚举值：</p><ul><li>hardsub： 压制字幕（硬字幕，默认）</li><li>softsub： 外挂字幕（HLS + WebVTT)</li></ul><p>默认值：hardsub</p>
 * @method string getSubtitleLangType() 获取<p>单语或双语选项</p><p>枚举值：</p><ul><li>mono： 单语字幕</li><li>dual： 双语字幕</li></ul><p>默认值：mono</p>
 * @method void setSubtitleLangType(string $SubtitleLangType) 设置<p>单语或双语选项</p><p>枚举值：</p><ul><li>mono： 单语字幕</li><li>dual： 双语字幕</li></ul><p>默认值：mono</p>
 */
class SubtitleTemplate extends AbstractModel
{
    /**
     * @var integer <p>模板 ID 。 CreateSubtitleTemplate 时，此参数不传。<br>ModifySubtitleTemplate 时，此参数必传。</p>
     */
    public $TemplateId;

    /**
     * @var string <p>模板名称。 CreateSubtitleTemplate 必填。前缀必须为subtitle ，名称总长度为9-38字节。</p>
     */
    public $TemplateName;

    /**
     * @var string <p>字幕描述信息。</p>
     */
    public $Description;

    /**
     * @var string <p>字体。</p>
     */
    public $Font;

    /**
     * @var string <p>字体颜色。</p>
     */
    public $FontColor;

    /**
     * @var integer <p>是否展示背景框。0：不展示；3：展示。</p>
     */
    public $DisplayBackgroundBox;

    /**
     * @var integer <p>水平距离。</p>
     */
    public $XPositionPercent;

    /**
     * @var integer <p>垂直距离。</p>
     */
    public $YPositionPercent;

    /**
     * @var integer <p>最大显示行数。</p>
     */
    public $MaxLines;

    /**
     * @var integer <p>每行最大字数。</p>
     */
    public $MaxWordsPerLine;

    /**
     * @var string <p>预览内容。</p>
     */
    public $PreviewContent;

    /**
     * @var integer <p>预览窗口宽。</p>
     */
    public $PreviewWindowWidth;

    /**
     * @var integer <p>预览窗口高。</p>
     */
    public $PreviewWindowHeight;

    /**
     * @var integer <p>背景框颜色。</p>
     */
    public $BackgroundBoxColor;

    /**
     * @var integer <p>背景框不透明度：0表示完全透明，100表示完全不透明。</p>
     */
    public $BackgroundBoxAlpha;

    /**
     * @var string <p>音视频源的语言类型。<br>zh（中文）、en（英语）、ja（日语）、ko（韩语）。</p>
     */
    public $SourceLanguage;

    /**
     * @var array <p>目标语言。</p>
     */
    public $TargetLanguage;

    /**
     * @var integer <p>int</p><p>默认值：0</p><p>模式：0.字幕、1.字幕+同声传译。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var string <p>翻译字幕字体。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TranslateSubtitleFont;

    /**
     * @var integer <p>翻译字体的颜色。</p>
     */
    public $TranslateSubtitleFontColor;

    /**
     * @var integer <p>字幕展示效果。1:延时稳态展示; 2.实时动态展示。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DisplayMode;

    /**
     * @var integer <p>字幕延迟展示时间,单位毫秒,只当display_mode为1时生效。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DelayTimeMS;

    /**
     * @var integer <p>热词 ID 。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HotWordsConfID;

    /**
     * @var integer <p>术语库id。</p>
     */
    public $TermBaseConfID;

    /**
     * @var integer <p>字幕背景类型, 1:预置样式, 2:自定义上传。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BackgroundType;

    /**
     * @var integer <p>文本框的宽度占视频总宽度的百分比，范围是0-100。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TextBoxWidthPercent;

    /**
     * @var string <p>背景图片的url，图片上传到cos后的地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BackgroudPicURL;

    /**
     * @var integer <p>背景图片距 字幕内容最左侧的距离 占视频总宽度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BackgroundPicXPositionPercent;

    /**
     * @var integer <p>背景图片距 字幕内容最左上角的距离 占视频总高度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BackgroundPicYPositionPercent;

    /**
     * @var integer <p>背景图片的宽度占字幕总宽度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BackgroundPicWidthPercent;

    /**
     * @var integer <p>背景图片的高度占字幕总高度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BackgroundPicHeightPercent;

    /**
     * @var integer <p>文本框与左侧的距离占视频总宽度的百分比，范围是0-10000</p>
     */
    public $TextBoxXPositionPercent;

    /**
     * @var integer <p>文本框与底部的距离占视频总高度的百分比，范围是0-10000</p>
     */
    public $TextBoxYPositionPercent;

    /**
     * @var integer <p>实时声译音色id,具体值需要参考腾讯云语音合成(TTS)服务支持的音色id列表。1代表同声的音色。</p>
     */
    public $AudioTranslationVoiceType;

    /**
     * @var integer <p>绑定的审核模板id</p><p>默认值：0</p><p>默认为0，代表没有绑定审核模板</p>
     */
    public $AuditConfId;

    /**
     * @var string <p>绑定的审核模板的biztype</p>
     */
    public $AudioTextBizType;

    /**
     * @var string <p>字幕模式</p><p>枚举值：</p><ul><li>hardsub： 压制字幕（硬字幕，默认）</li><li>softsub： 外挂字幕（HLS + WebVTT)</li></ul><p>默认值：hardsub</p>
     */
    public $Mode;

    /**
     * @var string <p>单语或双语选项</p><p>枚举值：</p><ul><li>mono： 单语字幕</li><li>dual： 双语字幕</li></ul><p>默认值：mono</p>
     */
    public $SubtitleLangType;

    /**
     * @param integer $TemplateId <p>模板 ID 。 CreateSubtitleTemplate 时，此参数不传。<br>ModifySubtitleTemplate 时，此参数必传。</p>
     * @param string $TemplateName <p>模板名称。 CreateSubtitleTemplate 必填。前缀必须为subtitle ，名称总长度为9-38字节。</p>
     * @param string $Description <p>字幕描述信息。</p>
     * @param string $Font <p>字体。</p>
     * @param string $FontColor <p>字体颜色。</p>
     * @param integer $DisplayBackgroundBox <p>是否展示背景框。0：不展示；3：展示。</p>
     * @param integer $XPositionPercent <p>水平距离。</p>
     * @param integer $YPositionPercent <p>垂直距离。</p>
     * @param integer $MaxLines <p>最大显示行数。</p>
     * @param integer $MaxWordsPerLine <p>每行最大字数。</p>
     * @param string $PreviewContent <p>预览内容。</p>
     * @param integer $PreviewWindowWidth <p>预览窗口宽。</p>
     * @param integer $PreviewWindowHeight <p>预览窗口高。</p>
     * @param integer $BackgroundBoxColor <p>背景框颜色。</p>
     * @param integer $BackgroundBoxAlpha <p>背景框不透明度：0表示完全透明，100表示完全不透明。</p>
     * @param string $SourceLanguage <p>音视频源的语言类型。<br>zh（中文）、en（英语）、ja（日语）、ko（韩语）。</p>
     * @param array $TargetLanguage <p>目标语言。</p>
     * @param integer $Type <p>int</p><p>默认值：0</p><p>模式：0.字幕、1.字幕+同声传译。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TranslateSubtitleFont <p>翻译字幕字体。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TranslateSubtitleFontColor <p>翻译字体的颜色。</p>
     * @param integer $DisplayMode <p>字幕展示效果。1:延时稳态展示; 2.实时动态展示。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $DelayTimeMS <p>字幕延迟展示时间,单位毫秒,只当display_mode为1时生效。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $HotWordsConfID <p>热词 ID 。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TermBaseConfID <p>术语库id。</p>
     * @param integer $BackgroundType <p>字幕背景类型, 1:预置样式, 2:自定义上传。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TextBoxWidthPercent <p>文本框的宽度占视频总宽度的百分比，范围是0-100。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BackgroudPicURL <p>背景图片的url，图片上传到cos后的地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BackgroundPicXPositionPercent <p>背景图片距 字幕内容最左侧的距离 占视频总宽度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BackgroundPicYPositionPercent <p>背景图片距 字幕内容最左上角的距离 占视频总高度的百分比 范围是-10000-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BackgroundPicWidthPercent <p>背景图片的宽度占字幕总宽度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BackgroundPicHeightPercent <p>背景图片的高度占字幕总高度的百分比，范围是0-10000。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TextBoxXPositionPercent <p>文本框与左侧的距离占视频总宽度的百分比，范围是0-10000</p>
     * @param integer $TextBoxYPositionPercent <p>文本框与底部的距离占视频总高度的百分比，范围是0-10000</p>
     * @param integer $AudioTranslationVoiceType <p>实时声译音色id,具体值需要参考腾讯云语音合成(TTS)服务支持的音色id列表。1代表同声的音色。</p>
     * @param integer $AuditConfId <p>绑定的审核模板id</p><p>默认值：0</p><p>默认为0，代表没有绑定审核模板</p>
     * @param string $AudioTextBizType <p>绑定的审核模板的biztype</p>
     * @param string $Mode <p>字幕模式</p><p>枚举值：</p><ul><li>hardsub： 压制字幕（硬字幕，默认）</li><li>softsub： 外挂字幕（HLS + WebVTT)</li></ul><p>默认值：hardsub</p>
     * @param string $SubtitleLangType <p>单语或双语选项</p><p>枚举值：</p><ul><li>mono： 单语字幕</li><li>dual： 双语字幕</li></ul><p>默认值：mono</p>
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
        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }

        if (array_key_exists("TemplateName",$param) and $param["TemplateName"] !== null) {
            $this->TemplateName = $param["TemplateName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Font",$param) and $param["Font"] !== null) {
            $this->Font = $param["Font"];
        }

        if (array_key_exists("FontColor",$param) and $param["FontColor"] !== null) {
            $this->FontColor = $param["FontColor"];
        }

        if (array_key_exists("DisplayBackgroundBox",$param) and $param["DisplayBackgroundBox"] !== null) {
            $this->DisplayBackgroundBox = $param["DisplayBackgroundBox"];
        }

        if (array_key_exists("XPositionPercent",$param) and $param["XPositionPercent"] !== null) {
            $this->XPositionPercent = $param["XPositionPercent"];
        }

        if (array_key_exists("YPositionPercent",$param) and $param["YPositionPercent"] !== null) {
            $this->YPositionPercent = $param["YPositionPercent"];
        }

        if (array_key_exists("MaxLines",$param) and $param["MaxLines"] !== null) {
            $this->MaxLines = $param["MaxLines"];
        }

        if (array_key_exists("MaxWordsPerLine",$param) and $param["MaxWordsPerLine"] !== null) {
            $this->MaxWordsPerLine = $param["MaxWordsPerLine"];
        }

        if (array_key_exists("PreviewContent",$param) and $param["PreviewContent"] !== null) {
            $this->PreviewContent = $param["PreviewContent"];
        }

        if (array_key_exists("PreviewWindowWidth",$param) and $param["PreviewWindowWidth"] !== null) {
            $this->PreviewWindowWidth = $param["PreviewWindowWidth"];
        }

        if (array_key_exists("PreviewWindowHeight",$param) and $param["PreviewWindowHeight"] !== null) {
            $this->PreviewWindowHeight = $param["PreviewWindowHeight"];
        }

        if (array_key_exists("BackgroundBoxColor",$param) and $param["BackgroundBoxColor"] !== null) {
            $this->BackgroundBoxColor = $param["BackgroundBoxColor"];
        }

        if (array_key_exists("BackgroundBoxAlpha",$param) and $param["BackgroundBoxAlpha"] !== null) {
            $this->BackgroundBoxAlpha = $param["BackgroundBoxAlpha"];
        }

        if (array_key_exists("SourceLanguage",$param) and $param["SourceLanguage"] !== null) {
            $this->SourceLanguage = $param["SourceLanguage"];
        }

        if (array_key_exists("TargetLanguage",$param) and $param["TargetLanguage"] !== null) {
            $this->TargetLanguage = $param["TargetLanguage"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("TranslateSubtitleFont",$param) and $param["TranslateSubtitleFont"] !== null) {
            $this->TranslateSubtitleFont = $param["TranslateSubtitleFont"];
        }

        if (array_key_exists("TranslateSubtitleFontColor",$param) and $param["TranslateSubtitleFontColor"] !== null) {
            $this->TranslateSubtitleFontColor = $param["TranslateSubtitleFontColor"];
        }

        if (array_key_exists("DisplayMode",$param) and $param["DisplayMode"] !== null) {
            $this->DisplayMode = $param["DisplayMode"];
        }

        if (array_key_exists("DelayTimeMS",$param) and $param["DelayTimeMS"] !== null) {
            $this->DelayTimeMS = $param["DelayTimeMS"];
        }

        if (array_key_exists("HotWordsConfID",$param) and $param["HotWordsConfID"] !== null) {
            $this->HotWordsConfID = $param["HotWordsConfID"];
        }

        if (array_key_exists("TermBaseConfID",$param) and $param["TermBaseConfID"] !== null) {
            $this->TermBaseConfID = $param["TermBaseConfID"];
        }

        if (array_key_exists("BackgroundType",$param) and $param["BackgroundType"] !== null) {
            $this->BackgroundType = $param["BackgroundType"];
        }

        if (array_key_exists("TextBoxWidthPercent",$param) and $param["TextBoxWidthPercent"] !== null) {
            $this->TextBoxWidthPercent = $param["TextBoxWidthPercent"];
        }

        if (array_key_exists("BackgroudPicURL",$param) and $param["BackgroudPicURL"] !== null) {
            $this->BackgroudPicURL = $param["BackgroudPicURL"];
        }

        if (array_key_exists("BackgroundPicXPositionPercent",$param) and $param["BackgroundPicXPositionPercent"] !== null) {
            $this->BackgroundPicXPositionPercent = $param["BackgroundPicXPositionPercent"];
        }

        if (array_key_exists("BackgroundPicYPositionPercent",$param) and $param["BackgroundPicYPositionPercent"] !== null) {
            $this->BackgroundPicYPositionPercent = $param["BackgroundPicYPositionPercent"];
        }

        if (array_key_exists("BackgroundPicWidthPercent",$param) and $param["BackgroundPicWidthPercent"] !== null) {
            $this->BackgroundPicWidthPercent = $param["BackgroundPicWidthPercent"];
        }

        if (array_key_exists("BackgroundPicHeightPercent",$param) and $param["BackgroundPicHeightPercent"] !== null) {
            $this->BackgroundPicHeightPercent = $param["BackgroundPicHeightPercent"];
        }

        if (array_key_exists("TextBoxXPositionPercent",$param) and $param["TextBoxXPositionPercent"] !== null) {
            $this->TextBoxXPositionPercent = $param["TextBoxXPositionPercent"];
        }

        if (array_key_exists("TextBoxYPositionPercent",$param) and $param["TextBoxYPositionPercent"] !== null) {
            $this->TextBoxYPositionPercent = $param["TextBoxYPositionPercent"];
        }

        if (array_key_exists("AudioTranslationVoiceType",$param) and $param["AudioTranslationVoiceType"] !== null) {
            $this->AudioTranslationVoiceType = $param["AudioTranslationVoiceType"];
        }

        if (array_key_exists("AuditConfId",$param) and $param["AuditConfId"] !== null) {
            $this->AuditConfId = $param["AuditConfId"];
        }

        if (array_key_exists("AudioTextBizType",$param) and $param["AudioTextBizType"] !== null) {
            $this->AudioTextBizType = $param["AudioTextBizType"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("SubtitleLangType",$param) and $param["SubtitleLangType"] !== null) {
            $this->SubtitleLangType = $param["SubtitleLangType"];
        }
    }
}
