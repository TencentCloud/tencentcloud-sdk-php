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
 * CreateQuery请求参数结构体
 *
 * @method string getQueryName() 获取<p>SQL脚本名称，必填</p>
 * @method void setQueryName(string $QueryName) 设置<p>SQL脚本名称，必填</p>
 * @method string getWorkspaceId() 获取<p>工作空间ID，必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，必填</p>
 * @method string getParentFolderId() 获取<p>父文件夹ID，根目录为空字符串。来源：ListFiles 接口返回的 FileId</p>
 * @method void setParentFolderId(string $ParentFolderId) 设置<p>父文件夹ID，根目录为空字符串。来源：ListFiles 接口返回的 FileId</p>
 */
class CreateQueryRequest extends AbstractModel
{
    /**
     * @var string <p>SQL脚本名称，必填</p>
     */
    public $QueryName;

    /**
     * @var string <p>工作空间ID，必填</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>父文件夹ID，根目录为空字符串。来源：ListFiles 接口返回的 FileId</p>
     */
    public $ParentFolderId;

    /**
     * @param string $QueryName <p>SQL脚本名称，必填</p>
     * @param string $WorkspaceId <p>工作空间ID，必填</p>
     * @param string $ParentFolderId <p>父文件夹ID，根目录为空字符串。来源：ListFiles 接口返回的 FileId</p>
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
        if (array_key_exists("QueryName",$param) and $param["QueryName"] !== null) {
            $this->QueryName = $param["QueryName"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ParentFolderId",$param) and $param["ParentFolderId"] !== null) {
            $this->ParentFolderId = $param["ParentFolderId"];
        }
    }
}
