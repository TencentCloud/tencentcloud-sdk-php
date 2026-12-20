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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateSemanticModel请求参数结构体
 *
 * @method string getYamlContent() 获取<p>YAML</p>
 * @method void setYamlContent(string $YamlContent) 设置<p>YAML</p>
 * @method string getWorkspaceId() 获取<p>工作空间ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID</p>
 * @method boolean getAsync() 获取<p>异步开关,缺省false保持同步</p>
 * @method void setAsync(boolean $Async) 设置<p>异步开关,缺省false保持同步</p>
 * @method boolean getForce() 获取<p>强制下线开关,缺省false保持存量校验;Async+Force可组合</p>
 * @method void setForce(boolean $Force) 设置<p>强制下线开关,缺省false保持存量校验;Async+Force可组合</p>
 */
class UpdateSemanticModelRequest extends AbstractModel
{
    /**
     * @var string <p>YAML</p>
     */
    public $YamlContent;

    /**
     * @var string <p>工作空间ID</p>
     */
    public $WorkspaceId;

    /**
     * @var boolean <p>异步开关,缺省false保持同步</p>
     */
    public $Async;

    /**
     * @var boolean <p>强制下线开关,缺省false保持存量校验;Async+Force可组合</p>
     */
    public $Force;

    /**
     * @param string $YamlContent <p>YAML</p>
     * @param string $WorkspaceId <p>工作空间ID</p>
     * @param boolean $Async <p>异步开关,缺省false保持同步</p>
     * @param boolean $Force <p>强制下线开关,缺省false保持存量校验;Async+Force可组合</p>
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
        if (array_key_exists("YamlContent",$param) and $param["YamlContent"] !== null) {
            $this->YamlContent = $param["YamlContent"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Async",$param) and $param["Async"] !== null) {
            $this->Async = $param["Async"];
        }

        if (array_key_exists("Force",$param) and $param["Force"] !== null) {
            $this->Force = $param["Force"];
        }
    }
}
