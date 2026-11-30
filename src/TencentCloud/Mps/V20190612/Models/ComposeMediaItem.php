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
 * 视频编辑/合成任务 轨道元素信息。
 *
 * @method string getType() 获取<p>元素类型。取值有：</p><li>Video：视频元素。</li><li>Audio：音频元素。</li><li>Image：图片元素。</li><li>Transition：转场元素。</li><li>Subtitle：字幕元素。</li><li>Empty：空白元素。</li>
 * @method void setType(string $Type) 设置<p>元素类型。取值有：</p><li>Video：视频元素。</li><li>Audio：音频元素。</li><li>Image：图片元素。</li><li>Transition：转场元素。</li><li>Subtitle：字幕元素。</li><li>Empty：空白元素。</li>
 * @method ComposeVideoItem getVideo() 获取<p>视频元素，当 Type = Video 时有效。</p>
 * @method void setVideo(ComposeVideoItem $Video) 设置<p>视频元素，当 Type = Video 时有效。</p>
 * @method ComposeAudioItem getAudio() 获取<p>音频元素，当 Type = Audio 时有效。</p>
 * @method void setAudio(ComposeAudioItem $Audio) 设置<p>音频元素，当 Type = Audio 时有效。</p>
 * @method ComposeImageItem getImage() 获取<p>图片元素，当 Type = Image 时有效。</p>
 * @method void setImage(ComposeImageItem $Image) 设置<p>图片元素，当 Type = Image 时有效。</p>
 * @method ComposeTransitionItem getTransition() 获取<p>转场元素，当 Type = Transition 时有效。</p>
 * @method void setTransition(ComposeTransitionItem $Transition) 设置<p>转场元素，当 Type = Transition 时有效。</p>
 * @method ComposeSubtitleItem getSubtitle() 获取<p>字幕元素，当&nbsp;Type = Subtitle 时有效。</p>
 * @method void setSubtitle(ComposeSubtitleItem $Subtitle) 设置<p>字幕元素，当&nbsp;Type = Subtitle 时有效。</p>
 * @method ComposeEmptyItem getEmpty() 获取<p>空白元素，当 Type = Empty 时有效。用于时间轴的占位。</p>
 * @method void setEmpty(ComposeEmptyItem $Empty) 设置<p>空白元素，当 Type = Empty 时有效。用于时间轴的占位。</p>
 */
class ComposeMediaItem extends AbstractModel
{
    /**
     * @var string <p>元素类型。取值有：</p><li>Video：视频元素。</li><li>Audio：音频元素。</li><li>Image：图片元素。</li><li>Transition：转场元素。</li><li>Subtitle：字幕元素。</li><li>Empty：空白元素。</li>
     */
    public $Type;

    /**
     * @var ComposeVideoItem <p>视频元素，当 Type = Video 时有效。</p>
     */
    public $Video;

    /**
     * @var ComposeAudioItem <p>音频元素，当 Type = Audio 时有效。</p>
     */
    public $Audio;

    /**
     * @var ComposeImageItem <p>图片元素，当 Type = Image 时有效。</p>
     */
    public $Image;

    /**
     * @var ComposeTransitionItem <p>转场元素，当 Type = Transition 时有效。</p>
     */
    public $Transition;

    /**
     * @var ComposeSubtitleItem <p>字幕元素，当&nbsp;Type = Subtitle 时有效。</p>
     */
    public $Subtitle;

    /**
     * @var ComposeEmptyItem <p>空白元素，当 Type = Empty 时有效。用于时间轴的占位。</p>
     */
    public $Empty;

    /**
     * @param string $Type <p>元素类型。取值有：</p><li>Video：视频元素。</li><li>Audio：音频元素。</li><li>Image：图片元素。</li><li>Transition：转场元素。</li><li>Subtitle：字幕元素。</li><li>Empty：空白元素。</li>
     * @param ComposeVideoItem $Video <p>视频元素，当 Type = Video 时有效。</p>
     * @param ComposeAudioItem $Audio <p>音频元素，当 Type = Audio 时有效。</p>
     * @param ComposeImageItem $Image <p>图片元素，当 Type = Image 时有效。</p>
     * @param ComposeTransitionItem $Transition <p>转场元素，当 Type = Transition 时有效。</p>
     * @param ComposeSubtitleItem $Subtitle <p>字幕元素，当&nbsp;Type = Subtitle 时有效。</p>
     * @param ComposeEmptyItem $Empty <p>空白元素，当 Type = Empty 时有效。用于时间轴的占位。</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Video",$param) and $param["Video"] !== null) {
            $this->Video = new ComposeVideoItem();
            $this->Video->deserialize($param["Video"]);
        }

        if (array_key_exists("Audio",$param) and $param["Audio"] !== null) {
            $this->Audio = new ComposeAudioItem();
            $this->Audio->deserialize($param["Audio"]);
        }

        if (array_key_exists("Image",$param) and $param["Image"] !== null) {
            $this->Image = new ComposeImageItem();
            $this->Image->deserialize($param["Image"]);
        }

        if (array_key_exists("Transition",$param) and $param["Transition"] !== null) {
            $this->Transition = new ComposeTransitionItem();
            $this->Transition->deserialize($param["Transition"]);
        }

        if (array_key_exists("Subtitle",$param) and $param["Subtitle"] !== null) {
            $this->Subtitle = new ComposeSubtitleItem();
            $this->Subtitle->deserialize($param["Subtitle"]);
        }

        if (array_key_exists("Empty",$param) and $param["Empty"] !== null) {
            $this->Empty = new ComposeEmptyItem();
            $this->Empty->deserialize($param["Empty"]);
        }
    }
}
