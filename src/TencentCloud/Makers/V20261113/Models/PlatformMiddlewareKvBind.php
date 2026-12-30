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
 * 平台请求中间件的 KV 命名空间绑定
 *
 * @method string getId() 获取<p>绑定记录 ID。</p>
 * @method void setId(string $Id) 设置<p>绑定记录 ID。</p>
 * @method string getZoneId() 获取<p>所属站点 ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>所属站点 ID。</p>
 * @method string getNamespaceId() 获取<p>命名空间 ID，与其它 KV 接口里的 OeKvNsId 相同。</p>
 * @method void setNamespaceId(string $NamespaceId) 设置<p>命名空间 ID，与其它 KV 接口里的 OeKvNsId 相同。</p>
 * @method string getVarName() 获取<p>脚本里使用的全局变量名。</p>
 * @method void setVarName(string $VarName) 设置<p>脚本里使用的全局变量名。</p>
 * @method string getNamespace() 获取<p>命名空间名称。</p>
 * @method void setNamespace(string $Namespace) 设置<p>命名空间名称。</p>
 * @method string getCreatedOn() 获取<p>创建时间。</p>
 * @method void setCreatedOn(string $CreatedOn) 设置<p>创建时间。</p>
 * @method string getModifiedOn() 获取<p>最近修改时间。</p>
 * @method void setModifiedOn(string $ModifiedOn) 设置<p>最近修改时间。</p>
 */
class PlatformMiddlewareKvBind extends AbstractModel
{
    /**
     * @var string <p>绑定记录 ID。</p>
     */
    public $Id;

    /**
     * @var string <p>所属站点 ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>命名空间 ID，与其它 KV 接口里的 OeKvNsId 相同。</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>脚本里使用的全局变量名。</p>
     */
    public $VarName;

    /**
     * @var string <p>命名空间名称。</p>
     */
    public $Namespace;

    /**
     * @var string <p>创建时间。</p>
     */
    public $CreatedOn;

    /**
     * @var string <p>最近修改时间。</p>
     */
    public $ModifiedOn;

    /**
     * @param string $Id <p>绑定记录 ID。</p>
     * @param string $ZoneId <p>所属站点 ID。</p>
     * @param string $NamespaceId <p>命名空间 ID，与其它 KV 接口里的 OeKvNsId 相同。</p>
     * @param string $VarName <p>脚本里使用的全局变量名。</p>
     * @param string $Namespace <p>命名空间名称。</p>
     * @param string $CreatedOn <p>创建时间。</p>
     * @param string $ModifiedOn <p>最近修改时间。</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("NamespaceId",$param) and $param["NamespaceId"] !== null) {
            $this->NamespaceId = $param["NamespaceId"];
        }

        if (array_key_exists("VarName",$param) and $param["VarName"] !== null) {
            $this->VarName = $param["VarName"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }

        if (array_key_exists("ModifiedOn",$param) and $param["ModifiedOn"] !== null) {
            $this->ModifiedOn = $param["ModifiedOn"];
        }
    }
}
