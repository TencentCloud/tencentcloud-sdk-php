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
 * GetQuery请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID，必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，必填</p>
 * @method boolean getIncludeContent() 获取<p>是否返回SQL脚本内容，true：返回，false：不返回，默认false</p>
 * @method void setIncludeContent(boolean $IncludeContent) 设置<p>是否返回SQL脚本内容，true：返回，false：不返回，默认false</p>
 * @method string getQueryId() 获取<p>SQL脚本ID，与QueryPath二选一。来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
 * @method void setQueryId(string $QueryId) 设置<p>SQL脚本ID，与QueryPath二选一。来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
 * @method string getQueryPath() 获取<p>SQL脚本路径，与QueryId入参二选一</p>
 * @method void setQueryPath(string $QueryPath) 设置<p>SQL脚本路径，与QueryId入参二选一</p>
 * @method string getVersionId() 获取<p>版本id（不带就读当前版本）来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
 * @method void setVersionId(string $VersionId) 设置<p>版本id（不带就读当前版本）来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
 */
class GetQueryRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID，必填</p>
     */
    public $WorkspaceId;

    /**
     * @var boolean <p>是否返回SQL脚本内容，true：返回，false：不返回，默认false</p>
     */
    public $IncludeContent;

    /**
     * @var string <p>SQL脚本ID，与QueryPath二选一。来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
     */
    public $QueryId;

    /**
     * @var string <p>SQL脚本路径，与QueryId入参二选一</p>
     */
    public $QueryPath;

    /**
     * @var string <p>版本id（不带就读当前版本）来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
     */
    public $VersionId;

    /**
     * @param string $WorkspaceId <p>工作空间ID，必填</p>
     * @param boolean $IncludeContent <p>是否返回SQL脚本内容，true：返回，false：不返回，默认false</p>
     * @param string $QueryId <p>SQL脚本ID，与QueryPath二选一。来源CreateQuery / ListQueryRuns 接口返回的 QueryId</p>
     * @param string $QueryPath <p>SQL脚本路径，与QueryId入参二选一</p>
     * @param string $VersionId <p>版本id（不带就读当前版本）来源：ListCodeFileVersions 接口返回的 VersionId。不传则读取最新版本</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("IncludeContent",$param) and $param["IncludeContent"] !== null) {
            $this->IncludeContent = $param["IncludeContent"];
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("QueryPath",$param) and $param["QueryPath"] !== null) {
            $this->QueryPath = $param["QueryPath"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }
    }
}
