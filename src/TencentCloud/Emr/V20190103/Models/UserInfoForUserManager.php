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
 * 添加的用户信息列表
 *
 * @method string getUserName() 获取<p>用户名</p>
 * @method void setUserName(string $UserName) 设置<p>用户名</p>
 * @method string getUserGroup() 获取<p>用户所属的组</p>
 * @method void setUserGroup(string $UserGroup) 设置<p>用户所属的组</p>
 * @method string getPassWord() 获取<p>密码</p>
 * @method void setPassWord(string $PassWord) 设置<p>密码</p>
 * @method string getReMark() 获取<p>备注</p>
 * @method void setReMark(string $ReMark) 设置<p>备注</p>
 * @method array getGroups() 获取<p>用户副组</p>
 * @method void setGroups(array $Groups) 设置<p>用户副组</p>
 * @method string getPassword() 获取<p>密码</p>
 * @method void setPassword(string $Password) 设置<p>密码</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 */
class UserInfoForUserManager extends AbstractModel
{
    /**
     * @var string <p>用户名</p>
     */
    public $UserName;

    /**
     * @var string <p>用户所属的组</p>
     */
    public $UserGroup;

    /**
     * @var string <p>密码</p>
     */
    public $PassWord;

    /**
     * @var string <p>备注</p>
     */
    public $ReMark;

    /**
     * @var array <p>用户副组</p>
     */
    public $Groups;

    /**
     * @var string <p>密码</p>
     */
    public $Password;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @param string $UserName <p>用户名</p>
     * @param string $UserGroup <p>用户所属的组</p>
     * @param string $PassWord <p>密码</p>
     * @param string $ReMark <p>备注</p>
     * @param array $Groups <p>用户副组</p>
     * @param string $Password <p>密码</p>
     * @param string $Remark <p>备注</p>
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
        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("UserGroup",$param) and $param["UserGroup"] !== null) {
            $this->UserGroup = $param["UserGroup"];
        }

        if (array_key_exists("PassWord",$param) and $param["PassWord"] !== null) {
            $this->PassWord = $param["PassWord"];
        }

        if (array_key_exists("ReMark",$param) and $param["ReMark"] !== null) {
            $this->ReMark = $param["ReMark"];
        }

        if (array_key_exists("Groups",$param) and $param["Groups"] !== null) {
            $this->Groups = $param["Groups"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }
    }
}
