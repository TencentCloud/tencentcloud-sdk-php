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
 * 视频形象重建任务输入
 *
 * @method string getUrl() 获取<p>需编辑的输入视频 URL。</p>
 * @method void setUrl(string $Url) 设置<p>需编辑的输入视频 URL。</p>
 * @method array getPersons() 获取<p>需编辑的人物。</p>
 * @method void setPersons(array $Persons) 设置<p>需编辑的人物。</p>
 * @method VideoFaceSwapOutputConfig getOutputConfig() 获取<p>视频形象重建任务输出配置。</p>
 * @method void setOutputConfig(VideoFaceSwapOutputConfig $OutputConfig) 设置<p>视频形象重建任务输出配置。</p>
 */
class VideoFaceSwapInput extends AbstractModel
{
    /**
     * @var string <p>需编辑的输入视频 URL。</p>
     */
    public $Url;

    /**
     * @var array <p>需编辑的人物。</p>
     */
    public $Persons;

    /**
     * @var VideoFaceSwapOutputConfig <p>视频形象重建任务输出配置。</p>
     */
    public $OutputConfig;

    /**
     * @param string $Url <p>需编辑的输入视频 URL。</p>
     * @param array $Persons <p>需编辑的人物。</p>
     * @param VideoFaceSwapOutputConfig $OutputConfig <p>视频形象重建任务输出配置。</p>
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

        if (array_key_exists("Persons",$param) and $param["Persons"] !== null) {
            $this->Persons = [];
            foreach ($param["Persons"] as $key => $value){
                $obj = new FaceSwapPerson();
                $obj->deserialize($value);
                array_push($this->Persons, $obj);
            }
        }

        if (array_key_exists("OutputConfig",$param) and $param["OutputConfig"] !== null) {
            $this->OutputConfig = new VideoFaceSwapOutputConfig();
            $this->OutputConfig->deserialize($param["OutputConfig"]);
        }
    }
}
