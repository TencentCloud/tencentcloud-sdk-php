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
 * 视频人物重建任务输入。
 *
 * @method string getUrl() 获取<p>需编辑的输入视频 URL。</p>
 * @method void setUrl(string $Url) 设置<p>需编辑的输入视频 URL。</p>
 * @method string getCharacterUrl() 获取<p>新角色图片 URL。</p>
 * @method void setCharacterUrl(string $CharacterUrl) 设置<p>新角色图片 URL。</p>
 * @method VideoCharacterSwapOutputConfig getOutputConfig() 获取<p>视频任务重建任务输出配置。</p>
 * @method void setOutputConfig(VideoCharacterSwapOutputConfig $OutputConfig) 设置<p>视频任务重建任务输出配置。</p>
 */
class VideoCharacterSwapInput extends AbstractModel
{
    /**
     * @var string <p>需编辑的输入视频 URL。</p>
     */
    public $Url;

    /**
     * @var string <p>新角色图片 URL。</p>
     */
    public $CharacterUrl;

    /**
     * @var VideoCharacterSwapOutputConfig <p>视频任务重建任务输出配置。</p>
     */
    public $OutputConfig;

    /**
     * @param string $Url <p>需编辑的输入视频 URL。</p>
     * @param string $CharacterUrl <p>新角色图片 URL。</p>
     * @param VideoCharacterSwapOutputConfig $OutputConfig <p>视频任务重建任务输出配置。</p>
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
        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("CharacterUrl",$param) and $param["CharacterUrl"] !== null) {
            $this->CharacterUrl = $param["CharacterUrl"];
        }

        if (array_key_exists("OutputConfig",$param) and $param["OutputConfig"] !== null) {
            $this->OutputConfig = new VideoCharacterSwapOutputConfig();
            $this->OutputConfig->deserialize($param["OutputConfig"]);
        }
    }
}
