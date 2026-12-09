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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteAuthUser请求参数结构体
 *
 * @method string getEnvId() 获取<p>环境id</p>
 * @method void setEnvId(string $EnvId) 设置<p>环境id</p>
 * @method string getId() 获取<p>单个用户UUID(与Ids二选一)</p>
 * @method void setId(string $Id) 设置<p>单个用户UUID(与Ids二选一)</p>
 * @method array getIds() 获取<p>批量用户UUID(与Id二选一)。最多支持 100 个。</p>
 * @method void setIds(array $Ids) 设置<p>批量用户UUID(与Id二选一)。最多支持 100 个。</p>
 * @method boolean getShouldSoftDelete() 获取<p>是否软删除(保留用户行，清凭证)</p>
 * @method void setShouldSoftDelete(boolean $ShouldSoftDelete) 设置<p>是否软删除(保留用户行，清凭证)</p>
 */
class DeleteAuthUserRequest extends AbstractModel
{
    /**
     * @var string <p>环境id</p>
     */
    public $EnvId;

    /**
     * @var string <p>单个用户UUID(与Ids二选一)</p>
     */
    public $Id;

    /**
     * @var array <p>批量用户UUID(与Id二选一)。最多支持 100 个。</p>
     */
    public $Ids;

    /**
     * @var boolean <p>是否软删除(保留用户行，清凭证)</p>
     */
    public $ShouldSoftDelete;

    /**
     * @param string $EnvId <p>环境id</p>
     * @param string $Id <p>单个用户UUID(与Ids二选一)</p>
     * @param array $Ids <p>批量用户UUID(与Id二选一)。最多支持 100 个。</p>
     * @param boolean $ShouldSoftDelete <p>是否软删除(保留用户行，清凭证)</p>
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
        if (array_key_exists("EnvId",$param) and $param["EnvId"] !== null) {
            $this->EnvId = $param["EnvId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Ids",$param) and $param["Ids"] !== null) {
            $this->Ids = $param["Ids"];
        }

        if (array_key_exists("ShouldSoftDelete",$param) and $param["ShouldSoftDelete"] !== null) {
            $this->ShouldSoftDelete = $param["ShouldSoftDelete"];
        }
    }
}
