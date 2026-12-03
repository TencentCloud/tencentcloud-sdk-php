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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 镜像 CLS MultiTopicSearchInformation
 *
 * @method string getTopicId() 获取要检索分析的日志主题 ID
 * @method void setTopicId(string $TopicId) 设置要检索分析的日志主题 ID
 * @method string getContext() 获取透传上次接口返回的 Context 值
 * @method void setContext(string $Context) 设置透传上次接口返回的 Context 值
 */
class ClsMultiTopicSearchInformation extends AbstractModel
{
    /**
     * @var string 要检索分析的日志主题 ID
     */
    public $TopicId;

    /**
     * @var string 透传上次接口返回的 Context 值
     */
    public $Context;

    /**
     * @param string $TopicId 要检索分析的日志主题 ID
     * @param string $Context 透传上次接口返回的 Context 值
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
        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("Context",$param) and $param["Context"] !== null) {
            $this->Context = $param["Context"];
        }
    }
}
