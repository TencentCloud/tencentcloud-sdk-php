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
 * PublishQuery请求参数结构体
 *
 * @method string getQueryId() 获取<p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
 * @method void setQueryId(string $QueryId) 设置<p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
 * @method string getWorkspaceId() 获取<p>工作空间ID，必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，必填</p>
 * @method QueryConfig getQueryConfig() 获取<p>SQL脚本配置，可选</p>
 * @method void setQueryConfig(QueryConfig $QueryConfig) 设置<p>SQL脚本配置，可选</p>
 * @method QueryStorage getStorage() 获取<p>SQL脚本存储信息（含脚本内容），可选</p>
 * @method void setStorage(QueryStorage $Storage) 设置<p>SQL脚本存储信息（含脚本内容），可选</p>
 */
class PublishQueryRequest extends AbstractModel
{
    /**
     * @var string <p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
     */
    public $QueryId;

    /**
     * @var string <p>工作空间ID，必填</p>
     */
    public $WorkspaceId;

    /**
     * @var QueryConfig <p>SQL脚本配置，可选</p>
     */
    public $QueryConfig;

    /**
     * @var QueryStorage <p>SQL脚本存储信息（含脚本内容），可选</p>
     */
    public $Storage;

    /**
     * @param string $QueryId <p>SQL脚本ID，必填。来源：CreateQuery / ListQueries 接口返回的 QueryId</p>
     * @param string $WorkspaceId <p>工作空间ID，必填</p>
     * @param QueryConfig $QueryConfig <p>SQL脚本配置，可选</p>
     * @param QueryStorage $Storage <p>SQL脚本存储信息（含脚本内容），可选</p>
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

        if (array_key_exists("QueryConfig",$param) and $param["QueryConfig"] !== null) {
            $this->QueryConfig = new QueryConfig();
            $this->QueryConfig->deserialize($param["QueryConfig"]);
        }

        if (array_key_exists("Storage",$param) and $param["Storage"] !== null) {
            $this->Storage = new QueryStorage();
            $this->Storage->deserialize($param["Storage"]);
        }
    }
}
