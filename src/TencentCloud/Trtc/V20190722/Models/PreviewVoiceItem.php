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
 * 试听声音信息
 *
 * @method string getVoiceId() 获取<p>音色id</p>
 * @method void setVoiceId(string $VoiceId) 设置<p>音色id</p>
 * @method string getPreviewAudio() 获取<p>试听音频url</p>
 * @method void setPreviewAudio(string $PreviewAudio) 设置<p>试听音频url</p>
 */
class PreviewVoiceItem extends AbstractModel
{
    /**
     * @var string <p>音色id</p>
     */
    public $VoiceId;

    /**
     * @var string <p>试听音频url</p>
     */
    public $PreviewAudio;

    /**
     * @param string $VoiceId <p>音色id</p>
     * @param string $PreviewAudio <p>试听音频url</p>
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
        if (array_key_exists("VoiceId",$param) and $param["VoiceId"] !== null) {
            $this->VoiceId = $param["VoiceId"];
        }

        if (array_key_exists("PreviewAudio",$param) and $param["PreviewAudio"] !== null) {
            $this->PreviewAudio = $param["PreviewAudio"];
        }
    }
}
