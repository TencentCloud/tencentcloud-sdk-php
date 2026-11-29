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
 * DeleteQuery请求参数结构体
 *
 * @method string getQueryId() 获取<p>SQL脚本ID，必填 来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
 * @method void setQueryId(string $QueryId) 设置<p>SQL脚本ID，必填 来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
 * @method string getWorkspaceId() 获取<p>工作空间ID，必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，必填</p>
 */
class DeleteQueryRequest extends AbstractModel
{
    /**
     * @var string <p>SQL脚本ID，必填 来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
     */
    public $QueryId;

    /**
     * @var string <p>工作空间ID，必填</p>
     */
    public $WorkspaceId;

    /**
     * @param string $QueryId <p>SQL脚本ID，必填 来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
     * @param string $WorkspaceId <p>工作空间ID，必填</p>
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
        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
