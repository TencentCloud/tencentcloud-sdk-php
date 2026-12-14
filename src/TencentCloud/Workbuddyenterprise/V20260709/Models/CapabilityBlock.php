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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 能力介绍的内容块，按 Type 取用对应字段：text 用 Text；image 用 URL/Alt；video 用 URL/Poster/Alt/DurationSeconds
 *
 * @method string getType() 获取<p>块类型：text / image / video，其他取值拒绝</p>
 * @method void setType(string $Type) 设置<p>块类型：text / image / video，其他取值拒绝</p>
 * @method string getText() 获取<p>文字块正文；Type=text 时必填，最多 2000 字符，不得携带 URL/Poster</p>
 * @method void setText(string $Text) 设置<p>文字块正文；Type=text 时必填，最多 2000 字符，不得携带 URL/Poster</p>
 * @method string getUrl() 获取<p>Url</p>
 * @method void setUrl(string $Url) 设置<p>Url</p>
 * @method string getAlt() 获取<p>图片替代文本 / 视频标题，最多 120 字符</p>
 * @method void setAlt(string $Alt) 设置<p>图片替代文本 / 视频标题，最多 120 字符</p>
 * @method string getPoster() 获取<p>视频封面；Type=video 时 URL 与 Poster 至少一个，只有 Poster 表示仅封面预览</p>
 * @method void setPoster(string $Poster) 设置<p>视频封面；Type=video 时 URL 与 Poster 至少一个，只有 Poster 表示仅封面预览</p>
 * @method integer getDurationSeconds() 获取<p>视频时长（秒），仅展示用，0 表示未知，不能为负</p>
 * @method void setDurationSeconds(integer $DurationSeconds) 设置<p>视频时长（秒），仅展示用，0 表示未知，不能为负</p>
 */
class CapabilityBlock extends AbstractModel
{
    /**
     * @var string <p>块类型：text / image / video，其他取值拒绝</p>
     */
    public $Type;

    /**
     * @var string <p>文字块正文；Type=text 时必填，最多 2000 字符，不得携带 URL/Poster</p>
     */
    public $Text;

    /**
     * @var string <p>Url</p>
     */
    public $Url;

    /**
     * @var string <p>图片替代文本 / 视频标题，最多 120 字符</p>
     */
    public $Alt;

    /**
     * @var string <p>视频封面；Type=video 时 URL 与 Poster 至少一个，只有 Poster 表示仅封面预览</p>
     */
    public $Poster;

    /**
     * @var integer <p>视频时长（秒），仅展示用，0 表示未知，不能为负</p>
     */
    public $DurationSeconds;

    /**
     * @param string $Type <p>块类型：text / image / video，其他取值拒绝</p>
     * @param string $Text <p>文字块正文；Type=text 时必填，最多 2000 字符，不得携带 URL/Poster</p>
     * @param string $Url <p>Url</p>
     * @param string $Alt <p>图片替代文本 / 视频标题，最多 120 字符</p>
     * @param string $Poster <p>视频封面；Type=video 时 URL 与 Poster 至少一个，只有 Poster 表示仅封面预览</p>
     * @param integer $DurationSeconds <p>视频时长（秒），仅展示用，0 表示未知，不能为负</p>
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

        if (array_key_exists("Text",$param) and $param["Text"] !== null) {
            $this->Text = $param["Text"];
        }

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("Alt",$param) and $param["Alt"] !== null) {
            $this->Alt = $param["Alt"];
        }

        if (array_key_exists("Poster",$param) and $param["Poster"] !== null) {
            $this->Poster = $param["Poster"];
        }

        if (array_key_exists("DurationSeconds",$param) and $param["DurationSeconds"] !== null) {
            $this->DurationSeconds = $param["DurationSeconds"];
        }
    }
}
