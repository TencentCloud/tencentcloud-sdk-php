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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetSSHKeyPairValue返回参数结构体
 *
 * @method string getSSHKeyID() 获取<p>SSH密钥对ID。</p>
 * @method void setSSHKeyID(string $SSHKeyID) 设置<p>SSH密钥对ID。</p>
 * @method string getPublicKey() 获取<p>公钥明文，使用base64编码。</p>
 * @method void setPublicKey(string $PublicKey) 设置<p>公钥明文，使用base64编码。</p>
 * @method string getPrivateKey() 获取<p>私钥明文，使用base64编码</p>
 * @method void setPrivateKey(string $PrivateKey) 设置<p>私钥明文，使用base64编码</p>
 * @method integer getProjectID() 获取<p>此密钥对所属的项目ID。</p>
 * @method void setProjectID(integer $ProjectID) 设置<p>此密钥对所属的项目ID。</p>
 * @method string getSSHKeyDescription() 获取<p>SSH密钥对的描述信息。<br>用户可以在CVM侧控制台对密钥对的描述信息进行修改。</p>
 * @method void setSSHKeyDescription(string $SSHKeyDescription) 设置<p>SSH密钥对的描述信息。<br>用户可以在CVM侧控制台对密钥对的描述信息进行修改。</p>
 * @method string getSSHKeyName() 获取<p>SSH密钥对的名称。<br>用户可以在CVM侧控制台对密钥对的名称进行修改。</p>
 * @method void setSSHKeyName(string $SSHKeyName) 设置<p>SSH密钥对的名称。<br>用户可以在CVM侧控制台对密钥对的名称进行修改。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class GetSSHKeyPairValueResponse extends AbstractModel
{
    /**
     * @var string <p>SSH密钥对ID。</p>
     */
    public $SSHKeyID;

    /**
     * @var string <p>公钥明文，使用base64编码。</p>
     */
    public $PublicKey;

    /**
     * @var string <p>私钥明文，使用base64编码</p>
     */
    public $PrivateKey;

    /**
     * @var integer <p>此密钥对所属的项目ID。</p>
     */
    public $ProjectID;

    /**
     * @var string <p>SSH密钥对的描述信息。<br>用户可以在CVM侧控制台对密钥对的描述信息进行修改。</p>
     */
    public $SSHKeyDescription;

    /**
     * @var string <p>SSH密钥对的名称。<br>用户可以在CVM侧控制台对密钥对的名称进行修改。</p>
     */
    public $SSHKeyName;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $SSHKeyID <p>SSH密钥对ID。</p>
     * @param string $PublicKey <p>公钥明文，使用base64编码。</p>
     * @param string $PrivateKey <p>私钥明文，使用base64编码</p>
     * @param integer $ProjectID <p>此密钥对所属的项目ID。</p>
     * @param string $SSHKeyDescription <p>SSH密钥对的描述信息。<br>用户可以在CVM侧控制台对密钥对的描述信息进行修改。</p>
     * @param string $SSHKeyName <p>SSH密钥对的名称。<br>用户可以在CVM侧控制台对密钥对的名称进行修改。</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("SSHKeyID",$param) and $param["SSHKeyID"] !== null) {
            $this->SSHKeyID = $param["SSHKeyID"];
        }

        if (array_key_exists("PublicKey",$param) and $param["PublicKey"] !== null) {
            $this->PublicKey = $param["PublicKey"];
        }

        if (array_key_exists("PrivateKey",$param) and $param["PrivateKey"] !== null) {
            $this->PrivateKey = $param["PrivateKey"];
        }

        if (array_key_exists("ProjectID",$param) and $param["ProjectID"] !== null) {
            $this->ProjectID = $param["ProjectID"];
        }

        if (array_key_exists("SSHKeyDescription",$param) and $param["SSHKeyDescription"] !== null) {
            $this->SSHKeyDescription = $param["SSHKeyDescription"];
        }

        if (array_key_exists("SSHKeyName",$param) and $param["SSHKeyName"] !== null) {
            $this->SSHKeyName = $param["SSHKeyName"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
