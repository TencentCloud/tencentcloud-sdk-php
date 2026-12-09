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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAirflowDagSource请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例id</p>
 * @method AirflowDagSourceInput getDagSource() 获取<p>dag目录源</p>
 * @method void setDagSource(AirflowDagSourceInput $DagSource) 设置<p>dag目录源</p>
 * @method AirflowGitCredentialInput getCredential() 获取<p>dag目录凭证</p>
 * @method void setCredential(AirflowGitCredentialInput $Credential) 设置<p>dag目录凭证</p>
 */
class ModifyAirflowDagSourceRequest extends AbstractModel
{
    /**
     * @var string <p>实例id</p>
     */
    public $InstanceId;

    /**
     * @var AirflowDagSourceInput <p>dag目录源</p>
     */
    public $DagSource;

    /**
     * @var AirflowGitCredentialInput <p>dag目录凭证</p>
     */
    public $Credential;

    /**
     * @param string $InstanceId <p>实例id</p>
     * @param AirflowDagSourceInput $DagSource <p>dag目录源</p>
     * @param AirflowGitCredentialInput $Credential <p>dag目录凭证</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("DagSource",$param) and $param["DagSource"] !== null) {
            $this->DagSource = new AirflowDagSourceInput();
            $this->DagSource->deserialize($param["DagSource"]);
        }

        if (array_key_exists("Credential",$param) and $param["Credential"] !== null) {
            $this->Credential = new AirflowGitCredentialInput();
            $this->Credential->deserialize($param["Credential"]);
        }
    }
}
