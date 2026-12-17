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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * BindKVNamespaceToProject请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID，须显式指定，至少包含一个非空白字符</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID，须显式指定，至少包含一个非空白字符</p>
 * @method string getNamespaceId() 获取<p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
 * @method void setNamespaceId(string $NamespaceId) 设置<p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
 * @method string getProjectId() 获取<p>同一站点下的项目 ID，至少包含一个非空白字符</p>
 * @method void setProjectId(string $ProjectId) 设置<p>同一站点下的项目 ID，至少包含一个非空白字符</p>
 * @method string getVarName() 获取<p>绑定变量名，1–63 位字母、数字或下划线，不能以数字开头；精确名称 MAKERS_KV_CACHE 为缓存保留名（区分大小写）</p>
 * @method void setVarName(string $VarName) 设置<p>绑定变量名，1–63 位字母、数字或下划线，不能以数字开头；精确名称 MAKERS_KV_CACHE 为缓存保留名（区分大小写）</p>
 */
class BindKVNamespaceToProjectRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID，须显式指定，至少包含一个非空白字符</p>
     */
    public $ZoneId;

    /**
     * @var string <p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>同一站点下的项目 ID，至少包含一个非空白字符</p>
     */
    public $ProjectId;

    /**
     * @var string <p>绑定变量名，1–63 位字母、数字或下划线，不能以数字开头；精确名称 MAKERS_KV_CACHE 为缓存保留名（区分大小写）</p>
     */
    public $VarName;

    /**
     * @param string $ZoneId <p>站点 ID，须显式指定，至少包含一个非空白字符</p>
     * @param string $NamespaceId <p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
     * @param string $ProjectId <p>同一站点下的项目 ID，至少包含一个非空白字符</p>
     * @param string $VarName <p>绑定变量名，1–63 位字母、数字或下划线，不能以数字开头；精确名称 MAKERS_KV_CACHE 为缓存保留名（区分大小写）</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("NamespaceId",$param) and $param["NamespaceId"] !== null) {
            $this->NamespaceId = $param["NamespaceId"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("VarName",$param) and $param["VarName"] !== null) {
            $this->VarName = $param["VarName"];
        }
    }
}
