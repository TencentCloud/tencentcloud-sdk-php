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
 * 轮播播放节目信息
 *
 * @method string getFileId() 获取<p>媒体文件标识。</p>
 * @method void setFileId(string $FileId) 设置<p>媒体文件标识。</p>
 * @method string getAudioVideoType() 获取<p>播放的音视频类型，Type 对应的格式必须为 HLS 格式。</p><p>枚举值：</p><ul><li>Transcode： 转码输出；转码输出会有多个模版，必须指定 Definition。 字段</li><li>Original： 原始音视频。</li><li>JustInTimeTranscode： 即时转码。</li></ul>
 * @method void setAudioVideoType(string $AudioVideoType) 设置<p>播放的音视频类型，Type 对应的格式必须为 HLS 格式。</p><p>枚举值：</p><ul><li>Transcode： 转码输出；转码输出会有多个模版，必须指定 Definition。 字段</li><li>Original： 原始音视频。</li><li>JustInTimeTranscode： 即时转码。</li></ul>
 * @method string getItemId() 获取<p>播放节目的 ID，由系统分配。</p>
 * @method void setItemId(string $ItemId) 设置<p>播放节目的 ID，由系统分配。</p>
 * @method integer getDefinition() 获取<p>指定播放的转码模板，当 AudioVideoType 为 Transcode 时必须指定。</p>
 * @method void setDefinition(integer $Definition) 设置<p>指定播放的转码模板，当 AudioVideoType 为 Transcode 时必须指定。</p>
 */
class RoundPlayListItemInfo extends AbstractModel
{
    /**
     * @var string <p>媒体文件标识。</p>
     */
    public $FileId;

    /**
     * @var string <p>播放的音视频类型，Type 对应的格式必须为 HLS 格式。</p><p>枚举值：</p><ul><li>Transcode： 转码输出；转码输出会有多个模版，必须指定 Definition。 字段</li><li>Original： 原始音视频。</li><li>JustInTimeTranscode： 即时转码。</li></ul>
     */
    public $AudioVideoType;

    /**
     * @var string <p>播放节目的 ID，由系统分配。</p>
     */
    public $ItemId;

    /**
     * @var integer <p>指定播放的转码模板，当 AudioVideoType 为 Transcode 时必须指定。</p>
     */
    public $Definition;

    /**
     * @param string $FileId <p>媒体文件标识。</p>
     * @param string $AudioVideoType <p>播放的音视频类型，Type 对应的格式必须为 HLS 格式。</p><p>枚举值：</p><ul><li>Transcode： 转码输出；转码输出会有多个模版，必须指定 Definition。 字段</li><li>Original： 原始音视频。</li><li>JustInTimeTranscode： 即时转码。</li></ul>
     * @param string $ItemId <p>播放节目的 ID，由系统分配。</p>
     * @param integer $Definition <p>指定播放的转码模板，当 AudioVideoType 为 Transcode 时必须指定。</p>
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
        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("AudioVideoType",$param) and $param["AudioVideoType"] !== null) {
            $this->AudioVideoType = $param["AudioVideoType"];
        }

        if (array_key_exists("ItemId",$param) and $param["ItemId"] !== null) {
            $this->ItemId = $param["ItemId"];
        }

        if (array_key_exists("Definition",$param) and $param["Definition"] !== null) {
            $this->Definition = $param["Definition"];
        }
    }
}
